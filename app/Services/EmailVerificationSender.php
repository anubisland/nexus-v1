<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace App\Services;

use App\Core\EmailTemplateBuilder;
use App\Core\Mailer;
use App\Core\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * EmailVerificationSender — issues a fresh email-verification token for a user
 * and emails the verification link.
 *
 * Callers must have the user's tenant set in TenantContext and should wrap the
 * call in LocaleContext::withLocale() so the email renders in the recipient's
 * preferred_language.
 */
class EmailVerificationSender
{
    /** Token expiry in seconds (24 hours) */
    public const TOKEN_EXPIRY_SECONDS = 86400;

    /**
     * @param array{id:int|string, email:string, first_name?:?string, tenant_id?:int|string|null} $user
     */
    public function issueAndSend(array $user): bool
    {
        $tenantId = (int) ($user['tenant_id'] ?? TenantContext::getId());
        $token = $this->storeNewToken((int) $user['id'], $tenantId);

        $verifyUrl = TenantContext::getFrontendUrl() . TenantContext::getSlugPrefix()
            . '/verify-email?token=' . $token;

        try {
            $tenantName = $this->tenantName($tenantId);
            $firstName = $user['first_name'] ?? '';
            $greeting = $firstName !== ''
                ? __('emails_misc.auth.verify_email_greeting', ['name' => htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'), 'community' => $tenantName])
                : __('emails_misc.auth.verify_email_greeting_fallback');

            $html = EmailTemplateBuilder::make()
                ->title(__('emails_misc.auth.verify_email_title'))
                ->greeting($greeting)
                ->paragraph(__('emails_misc.auth.verify_email_body'))
                ->paragraph(__('emails_misc.auth.verify_email_ignore'))
                ->button(__('emails_misc.auth.verify_email_cta'), $verifyUrl)
                ->render();

            return Mailer::forCurrentTenant()->send(
                $user['email'],
                __('emails_misc.auth.verify_email_subject', ['community' => $tenantName]),
                $html
            );
        } catch (\Throwable $e) {
            Log::error('[EmailVerification] Verification email failed: ' . $e->getMessage(), ['user_id' => $user['id'], 'tenant_id' => $tenantId]);
            return false;
        }
    }

    /**
     * Replace any existing tokens for the user with a new one; returns the plain token.
     * Only a bcrypt hash is stored.
     */
    private function storeNewToken(int $userId, int $tenantId): string
    {
        $token = bin2hex(random_bytes(32));

        DB::delete(
            'DELETE FROM email_verification_tokens WHERE user_id = ? AND tenant_id = ?',
            [$userId, $tenantId]
        );
        DB::insert(
            'INSERT INTO email_verification_tokens (user_id, tenant_id, token, expires_at) VALUES (?, ?, ?, ?)',
            [$userId, $tenantId, password_hash($token, PASSWORD_DEFAULT), date('Y-m-d H:i:s', time() + self::TOKEN_EXPIRY_SECONDS)]
        );

        return $token;
    }

    private function tenantName(int $tenantId): string
    {
        try {
            $row = DB::selectOne('SELECT name FROM tenants WHERE id = ?', [$tenantId]);
            return $row->name ?? 'Project NEXUS';
        } catch (\Throwable $e) {
            return 'Project NEXUS';
        }
    }
}
