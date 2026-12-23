<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace App\Services;

use App\Core\TenantContext;
use App\I18n\LocaleContext;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Approved volunteer hours the organisation could not afford at the time.
 */
class OwedVolunteerHoursService
{
    /** Remember that these hours are still to be paid. Call inside the approval transaction. */
    public static function record(int $tenantId, int $logId): void
    {
        DB::table('vol_logs')
            ->where('id', $logId)
            ->where('tenant_id', $tenantId)
            ->update(['payment_due_at' => now()]);
    }

    /**
     * Approve or decline pending hours on behalf of the community's admins, and pay them if the
     * organisation has auto-pay on. The approval and the debt are saved together, so hours that
     * cannot be paid now are paid at the next top-up.
     *
     * @return array{reviewed: bool, payment_result: ?string} reviewed is false when somebody else was first
     */
    public static function review(int $tenantId, int $logId, bool $approve): array
    {
        $orgToSettle = null;
        $claimed = DB::transaction(function () use ($tenantId, $logId, $approve, &$orgToSettle) {
            $claimed = DB::table('vol_logs')
                ->where('id', $logId)
                ->where('tenant_id', $tenantId)
                ->where('status', 'pending')
                ->update(['status' => $approve ? 'approved' : 'declined', 'updated_at' => now()]);

            if ($claimed === 1 && $approve) {
                $orgToSettle = DB::table('vol_logs as l')
                    ->join('vol_organizations as o', 'o.id', '=', 'l.organization_id')
                    ->where('l.id', $logId)
                    ->where('l.tenant_id', $tenantId)
                    ->where('o.tenant_id', $tenantId)
                    ->where('o.auto_pay_enabled', 1)
                    ->value('o.id');
                if ($orgToSettle !== null) {
                    self::record($tenantId, $logId);
                }
            }

            return $claimed === 1;
        });

        $paymentResult = null;
        if ($orgToSettle !== null) {
            self::settle((int) $orgToSettle);
            $stillOwed = DB::table('vol_logs')
                ->where('id', $logId)->where('tenant_id', $tenantId)->whereNotNull('payment_due_at')->exists();
            $paymentResult = $stillOwed ? 'insufficient_balance' : 'paid';
            if ($stillOwed) {
                self::notifyUnpaid($tenantId, $logId);
            }
        }

        return ['reviewed' => $claimed, 'payment_result' => $paymentResult];
    }

    /** Tell the volunteer to expect the hours later, and the owner to top up. */
    private static function notifyUnpaid(int $tenantId, int $logId): void
    {
        $log = DB::table('vol_logs as l')
            ->join('vol_organizations as o', 'o.id', '=', 'l.organization_id')
            ->where('l.id', $logId)->where('l.tenant_id', $tenantId)->where('o.tenant_id', $tenantId)
            ->first(['l.user_id', 'l.hours', 'o.id as org_id', 'o.user_id as owner_id']);

        self::send($tenantId, (int) $log->user_id, 'approved_unpaid', (float) $log->hours, '/volunteering?tab=hours');
        self::send($tenantId, (int) $log->owner_id, 'org_wallet_short', (float) $log->hours,
            "/volunteering/org/{$log->org_id}/dashboard?tab=wallet");
    }

    /**
     * Pay what the organisation owes, oldest first, until its wallet runs out.
     *
     * Call after the top-up has committed. Never throws: a failure here must not make a
     * successful deposit look failed, and whatever is left is tried at the next top-up.
     *
     * @return int number of log entries paid
     */
    public static function settle(int $volOrgId): int
    {
        $paid = 0;
        try {
            foreach (self::dueLogs($volOrgId) as $log) {
                $result = VolOrgWalletService::payVolunteer(
                    $volOrgId, (int) $log->user_id, (float) $log->hours, 0, null, (int) $log->id
                );
                if (! $result['success']) {
                    $code = $result['code'] ?? null;
                    if ($code === 'INSUFFICIENT_BALANCE') {
                        break; // keep the order so nobody is overtaken
                    }
                    if ($code !== 'NOT_OWED') { // NOT_OWED: a simultaneous top-up paid it
                        Log::warning('[OwedVolunteerHours] entry not paid', ['log_id' => $log->id, 'reason' => $result['message']]);
                    }
                    continue;
                }
                $paid++;
                self::send(TenantContext::getId(), (int) $log->user_id, 'owed_paid', (float) $log->hours, '/wallet');
            }
        } catch (\Throwable $e) {
            Log::error('[OwedVolunteerHours] settlement stopped', [
                'tenant_id' => TenantContext::getId(), 'org_id' => $volOrgId, 'paid' => $paid, 'error' => $e->getMessage(),
            ]);
        }

        return $paid;
    }

    private static function dueLogs(int $volOrgId): \Illuminate\Support\Collection
    {
        $tenantId = TenantContext::getId();

        return DB::table('vol_logs as l')
            ->join('vol_organizations as o', 'o.id', '=', 'l.organization_id')
            ->join('users as u', 'u.id', '=', 'l.user_id')
            ->where('l.tenant_id', $tenantId)
            ->where('o.tenant_id', $tenantId)
            ->where('u.tenant_id', $tenantId)
            ->where('l.organization_id', $volOrgId)
            ->where('l.status', 'approved')
            ->where('l.hours', '>', 0)
            ->where('o.auto_pay_enabled', 1)
            ->where('u.status', '!=', 'deleted')
            ->whereNotNull('l.payment_due_at')
            ->orderBy('l.payment_due_at')
            ->orderBy('l.id')
            ->get(['l.id', 'l.user_id', 'l.hours']);
    }

    /** In-app notification in the recipient's language. Never throws: the credits have already moved. */
    private static function send(int $tenantId, int $userId, string $key, float $hours, string $link): void
    {
        try {
            $locale = DB::table('users')->where('id', $userId)->where('tenant_id', $tenantId)->value('preferred_language');
            LocaleContext::withLocale($locale, fn () => Notification::createNotification(
                $userId,
                __("svc_notifications_2.vol_hours.{$key}", ['hours' => round($hours, 2)]),
                $link,
                'vol_hours_approved',
                false,
                $tenantId
            ));
        } catch (\Throwable $e) {
            Log::warning('[OwedVolunteerHours] notification failed', ['user_id' => $userId, 'key' => $key, 'error' => $e->getMessage()]);
        }
    }
}
