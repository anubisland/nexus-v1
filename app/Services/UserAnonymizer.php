<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * UserAnonymizer — the single implementation of "delete a user".
 *
 * Deleting a user never removes the users row: most foreign keys to users are
 * ON DELETE CASCADE, so a hard delete would erase transactions, wallet history,
 * exchanges, reviews and audit trails of *other* members. Instead the row is
 * kept, its PII is overwritten, its status set to 'deleted', and every
 * credential (password, 2FA, passkeys, sessions, API/refresh tokens, push
 * endpoints) is revoked so the account can never be used again.
 *
 * Financial and audit tables are intentionally not touched here.
 */
class UserAnonymizer
{
    public const STATUS_DELETED = 'deleted';

    /** Tables holding per-user credentials or device endpoints, keyed by user_id + tenant_id. */
    private const CREDENTIAL_TABLES = [
        'push_subscriptions',
        'fcm_device_tokens',
        'webauthn_credentials',
        'user_totp_settings',
        'user_backup_codes',
        // Social login links: without removing these, Google/Facebook sign-in
        // would open a fresh session on the anonymised row.
        'oauth_identities',
    ];

    /**
     * Anonymise a user inside its own transaction.
     *
     * @return bool false when no user with that id exists in the tenant
     */
    public static function anonymize(int $userId, int $tenantId): bool
    {
        $done = DB::transaction(fn () => self::anonymizeWithinTransaction($userId, $tenantId));

        if ($done) {
            self::afterCommit($userId);
        }

        return $done;
    }

    /**
     * Anonymise a user; the caller owns the surrounding transaction.
     * Call afterCommit() once the caller's transaction has committed.
     */
    public static function anonymizeWithinTransaction(int $userId, int $tenantId): bool
    {
        $exists = DB::table('users')
            ->where('id', $userId)
            ->where('tenant_id', $tenantId)
            ->lockForUpdate()
            ->exists();

        if (! $exists) {
            return false;
        }

        self::scrubUserRow($userId, $tenantId);
        self::revokeCredentials($userId, $tenantId);

        return true;
    }

    /** Best-effort cleanup of external state (search index); never throws. */
    public static function afterCommit(int $userId): void
    {
        try {
            SearchService::removeUser($userId);
        } catch (\Throwable $e) {
            // Error level: the anonymised profile stays searchable until reindexed.
            Log::error('[UserAnonymizer] search index removal failed', [
                'user_id' => $userId,
                'error'   => $e->getMessage(),
            ]);
        }
    }

    private static function scrubUserRow(int $userId, int $tenantId): void
    {
        $firstName = __('api.deleted_member_first_name');
        $lastName  = __('api.deleted_member_last_name');

        DB::table('users')
            ->where('id', $userId)
            ->where('tenant_id', $tenantId)
            ->update([
                'status'                => self::STATUS_DELETED,
                // Unique per user and non-routable (.invalid is reserved by RFC 2606).
                'email'                 => 'deleted-' . $userId . '@invalid.local',
                'username'              => null,
                'first_name'            => $firstName,
                'last_name'             => $lastName,
                'name'                  => $firstName . ' ' . $lastName,
                'organization_name'     => null,
                'date_of_birth'         => null,
                'phone'                 => null,
                'bio'                   => null,
                'tagline'               => null,
                'skills'                => null,
                'interests'             => null,
                'availability'          => null,
                'avatar_url'            => null,
                'location'              => null,
                'latitude'              => null,
                'longitude'             => null,
                'resume_headline'       => null,
                'resume_summary'        => null,
                'resume_searchable'     => 0,
                'safeguarding_notes'    => null,
                'stripe_customer_id'    => null,
                'password_hash'         => null,
                'password'              => null,
                'remember_token'        => null,
                'reset_token'           => null,
                'reset_token_expiry'    => null,
                'verification_token'    => null,
                'referral_code'         => null,
                'totp_enabled'          => 0,
                'biometric_enabled'     => 0,
                'push_enabled'          => 0,
                'privacy_search'        => 0,
                'show_on_leaderboard'   => 0,
                'federation_optin'      => 0,
                'federated_profile_visible' => 0,
                'is_approved'           => 0,
                'deleted_at'            => now(),
                'anonymized_at'         => now(),
            ]);
    }

    private static function revokeCredentials(int $userId, int $tenantId): void
    {
        foreach (self::CREDENTIAL_TABLES as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->where('user_id', $userId)->where('tenant_id', $tenantId)->delete();
            }
        }

        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->where('user_id', $userId)->delete();
        }

        if (Schema::hasTable('personal_access_tokens')) {
            DB::table('personal_access_tokens')
                ->where('tokenable_type', \App\Models\User::class)
                ->where('tokenable_id', $userId)
                ->delete();
        }

        // JWT access + refresh tokens ("log out everywhere").
        // Legacy social link table has no tenant_id; user ids are globally unique.
        if (Schema::hasTable('social_identities')) {
            DB::table('social_identities')->where('user_id', $userId)->delete();
        }

        // revokeAllTokensForUser() swallows errors and returns 0; a deleted account
        // must never keep working JWTs, so fail (and roll back) instead.
        if ((new TokenService())->revokeAllTokensForUser($userId) === 0) {
            throw new \RuntimeException("Token revocation failed for user {$userId}; anonymisation aborted");
        }
    }
}
