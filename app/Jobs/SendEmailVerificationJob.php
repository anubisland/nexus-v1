<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace App\Jobs;

use App\Core\TenantContext;
use App\I18n\LocaleContext;
use App\Services\EmailVerificationSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * SendEmailVerificationJob — issues a verification token and emails it.
 *
 * Dispatched by EmailVerificationController::resendVerificationByEmail so the
 * public endpoint does the same (cheap) work whether or not the account exists,
 * which keeps response timing from revealing registered emails.
 */
class SendEmailVerificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 60];

    public function __construct(
        public int $userId,
        public int $tenantId,
        public ?string $preferredLanguage = null,
    ) {
    }

    public function handle(EmailVerificationSender $sender): void
    {
        if (!TenantContext::setById($this->tenantId)) {
            // Don't run with a stale tenant from a previous job on this worker.
            $this->fail(new \RuntimeException("Tenant {$this->tenantId} not found for verification email"));
            return;
        }

        // Re-check at execution time: the user may have verified or been removed since dispatch.
        $row = DB::selectOne(
            'SELECT id, email, first_name, email_verified_at, tenant_id FROM users WHERE id = ? AND tenant_id = ?',
            [$this->userId, $this->tenantId]
        );
        if (!$row || !empty($row->email_verified_at)) {
            return;
        }

        $sent = LocaleContext::withLocale($this->preferredLanguage, fn () => $sender->issueAndSend((array) $row));
        if (!$sent) {
            // Throw so the queue retries ($tries/$backoff) instead of finishing silently.
            throw new \RuntimeException("Verification email send failed for user {$this->userId} tenant {$this->tenantId}");
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::error('[EmailVerification] Job failed permanently', [
            'user_id'   => $this->userId,
            'tenant_id' => $this->tenantId,
            'error'     => $e->getMessage(),
        ]);
    }
}
