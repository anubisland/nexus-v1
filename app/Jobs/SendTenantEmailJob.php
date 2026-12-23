<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace App\Jobs;

use App\Core\Mailer;
use App\Core\TenantContext;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

/**
 * Sends an email already rendered in the recipient's language.
 *
 * For requests that move credits: a slow mail server must not make a completed
 * payment look failed, because the user would then repeat it.
 */
class SendTenantEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(
        private readonly int $tenantId,
        private readonly string $to,
        private readonly string $subject,
        private readonly string $html,
    ) {}

    public function handle(): void
    {
        TenantContext::setById($this->tenantId);
        if (! Mailer::forCurrentTenant()->send($this->to, $this->subject, $this->html)) {
            throw new \RuntimeException('Mailer could not send the email');
        }
    }

    public function failed(\Throwable $e): void
    {
        Log::error('[SendTenantEmailJob] email not sent', ['tenant_id' => $this->tenantId, 'error' => $e->getMessage()]);
    }
}
