<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Core\ApiErrorCodes;
use App\Core\TenantContext;
use App\Core\RateLimiter;
use App\Services\RateLimitService;
use App\Services\EmailVerificationSender;
use App\Jobs\SendEmailVerificationJob;
use App\I18n\LocaleContext;
use Illuminate\Support\Facades\Log;

/**
 * EmailVerificationController -- Email verification endpoints.
 *
 * Converted from delegation to direct service calls.
 * Legacy: src/Controllers/Api/EmailVerificationApiController.php
 */
class EmailVerificationController extends BaseApiController
{
    protected bool $isV2Api = true;

    public function __construct(
        private readonly RateLimitService $rateLimitService,
    ) {}

    /** Minimum seconds between resend requests */
    private const RESEND_COOLDOWN_SECONDS = 60;

    /** POST /api/auth/verify-email */
    public function verifyEmail(): JsonResponse
    {
        // Rate limit by IP - 10 attempts per 15 minutes. Tightened from 20
        // because this endpoint validates a token; high attempt counts have
        // no legitimate use and only enable token-guessing.
        $this->rateLimit('verify_email', 10, 900);

        $token = $this->input('token');
        $tenantId = TenantContext::getId();

        if (empty($token)) {
            return $this->respondWithError(
                ApiErrorCodes::VALIDATION_REQUIRED_FIELD,
                __('api.verification_token_required'),
                'token',
                400
            );
        }

        // Find and validate the verification token (tenant-scoped)
        $verificationRecord = $this->findValidVerificationToken($token, $tenantId);

        if (!$verificationRecord) {
            return $this->respondWithError(
                ApiErrorCodes::AUTH_TOKEN_INVALID,
                __('api.invalid_verification_token'),
                'token',
                400
            );
        }

        $userId = $verificationRecord['user_id'];

        // Check if already verified (tenant-scoped)
        $userRow = DB::selectOne(
            "SELECT id, email_verified_at, is_verified FROM users WHERE id = ? AND tenant_id = ?",
            [$userId, $tenantId]
        );
        $user = $userRow ? (array)$userRow : null;

        if (!$user) {
            return $this->respondWithError(
                ApiErrorCodes::RESOURCE_NOT_FOUND,
                __('api.user_not_found'),
                null,
                404
            );
        }

        if (!empty($user['email_verified_at'])) {
            // Already verified - delete any remaining tokens and return success
            $this->cleanupVerificationTokens($userId, $tenantId);

            return $this->respondWithData([
                'verified' => true,
                'message' => __('api_controllers_1.email_verification.already_verified')
            ]);
        }

        // Mark user as verified and activate if pending (tenant-scoped)
        DB::update(
            "UPDATE users SET email_verified_at = NOW(), is_verified = 1, status = CASE WHEN status = 'pending' THEN 'active' ELSE status END WHERE id = ? AND tenant_id = ?",
            [$userId, $tenantId]
        );

        // Delete all verification tokens for this user in this tenant
        $this->cleanupVerificationTokens($userId, $tenantId);

        // Log the verification
        try {
            \App\Models\ActivityLog::log(
                $userId,
                'email_verified',
                'Email address verified via API'
            );
        } catch (\Throwable $e) {
            Log::warning('[EmailVerification] Failed to log email verification: ' . $e->getMessage());
        }

        // Award gamification points if available
        try {
            if (class_exists('\App\Models\Gamification')) {
                \App\Models\Gamification::awardPoints($userId, 'email_verified', 10, 'Verified email address');
            }
        } catch (\Throwable $e) {
            // Gamification is optional
        }

        return $this->respondWithData([
            'verified' => true,
            'message' => __('api_controllers_1.email_verification.verified_successfully')
        ]);
    }

    /** POST /api/auth/resend-verification */
    public function resendVerification(): JsonResponse
    {
        $userId = $this->requireAuth();

        // Rate limit by user - 1 request per minute
        $userKey = "resend_verification:user:{$userId}";
        if (!RateLimiter::attempt($userKey, 1, self::RESEND_COOLDOWN_SECONDS)) {
            return $this->respondWithError(
                ApiErrorCodes::RATE_LIMIT_EXCEEDED,
                __('api.verification_resend_cooldown'),
                null,
                429
            );
        }

        // Get user details (tenant-scoped)
        $tenantId = TenantContext::getId();
        $userRow = DB::selectOne(
            "SELECT id, email, first_name, email_verified_at, tenant_id, preferred_language FROM users WHERE id = ? AND tenant_id = ?",
            [$userId, $tenantId]
        );
        $user = $userRow ? (array)$userRow : null;

        if (!$user) {
            return $this->respondWithError(
                ApiErrorCodes::RESOURCE_NOT_FOUND,
                __('api.user_not_found'),
                null,
                404
            );
        }

        // Check if already verified
        if (!empty($user['email_verified_at'])) {
            return $this->respondWithData([
                'message' => __('api_controllers_1.email_verification.already_verified'),
                'already_verified' => true
            ]);
        }

        // Generate and send new verification email
        $this->sendVerificationEmail($user);

        return $this->respondWithData([
            'message' => __('api_controllers_1.email_verification.verification_sent')
        ]);
    }

    /** POST /api/auth/resend-verification-by-email */
    public function resendVerificationByEmail(): JsonResponse
    {
        // Rate limit by IP — 3 per 5 minutes (aggressive since unauthenticated)
        $ip = \App\Core\ClientIp::get();
        // check() returns true while attempts remain — reject when it is false.
        if (!$this->rateLimitService->check("resend_verify:$ip", 3, 300)) {
            return $this->respondWithError(
                ApiErrorCodes::RATE_LIMIT_EXCEEDED,
                __('api.rate_limit_exceeded'),
                null,
                429
            );
        }
        $this->rateLimitService->increment("resend_verify:$ip", 3, 300);

        $email = strtolower(trim((string) $this->input('email', '')));
        $tenantId = (int) TenantContext::getId();

        // Every branch returns this same 200 body so the response never reveals
        // whether the email is registered, verified, or on cooldown.
        $genericResponse = ['message' => __('api_controllers_1.email_verification.generic_resend')];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->respondWithData($genericResponse);
        }

        // Per-email cooldown, applied whether or not the account exists. The key
        // holds only a hash so raw addresses never land in the rate-limit store.
        $emailKey = 'resend_verify_email:' . $tenantId . ':' . hash('sha256', $email);
        if (!RateLimiter::attempt($emailKey, 1, self::RESEND_COOLDOWN_SECONDS)) {
            return $this->respondWithData($genericResponse);
        }

        $userRow = DB::selectOne(
            'SELECT id, email_verified_at, preferred_language FROM users WHERE email = ? AND tenant_id = ?',
            [$email, $tenantId]
        );

        // Token generation and sending happen in the queue so this request does
        // comparable work for existing and unknown accounts.
        if ($userRow && empty($userRow->email_verified_at)) {
            SendEmailVerificationJob::dispatch((int) $userRow->id, $tenantId, $userRow->preferred_language ?? null);
        }

        return $this->respondWithData($genericResponse);
    }

    /**
     * Send verification email to user
     */
    private function sendVerificationEmail(array $user): bool
    {
        return (bool) LocaleContext::withLocale(
            $user['preferred_language'] ?? null,
            fn () => app(EmailVerificationSender::class)->issueAndSend($user)
        );
    }

    /**
     * Find a valid (non-expired) verification token, scoped to tenant
     */
    private function findValidVerificationToken(string $token, int $tenantId): ?array
    {
        if (!$this->tokenTableExists()) {
            return null;
        }

        $records = DB::select(
            "SELECT * FROM email_verification_tokens WHERE tenant_id = ? AND expires_at > NOW()",
            [$tenantId]
        );

        foreach ($records as $record) {
            $recordArr = (array)$record;
            if (password_verify($token, $recordArr['token'])) {
                return $recordArr;
            }
        }

        return null;
    }

    /**
     * Delete all verification tokens for a user in a specific tenant
     */
    private function cleanupVerificationTokens(int $userId, ?int $tenantId = null): void
    {
        if (!$this->tokenTableExists()) {
            return;
        }

        $tenantId = $tenantId ?? TenantContext::getId();

        DB::delete(
            "DELETE FROM email_verification_tokens WHERE user_id = ? AND tenant_id = ?",
            [$userId, $tenantId]
        );
    }

    /**
     * Check if the token table exists
     */
    private function tokenTableExists(): bool
    {
        static $exists = null;

        if ($exists === null) {
            try {
                $result = DB::select(
                    "SHOW TABLES LIKE 'email_verification_tokens'"
                );
                $exists = !empty($result);
            } catch (\Throwable $e) {
                $exists = false;
            }
        }

        return $exists;
    }
}
