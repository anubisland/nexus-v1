<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Integration;

use App\Core\TenantContext;
use App\Models\User;
use App\Services\OwedVolunteerHoursService;
use App\Services\VolOrgWalletService;
use App\Services\VolunteerService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\Laravel\TestCase;

class OwedVolunteerHoursTest extends TestCase
{
    use DatabaseTransactions;

    private int $owner;
    private int $volunteer;
    private int $org;

    protected function setUp(): void
    {
        parent::setUp();
        TenantContext::setById($this->testTenantId);
        $this->owner = $this->member(20);
        $this->volunteer = $this->member(0);
        $this->org = (int) DB::table('vol_organizations')->insertGetId([
            'tenant_id' => $this->testTenantId, 'user_id' => $this->owner, 'name' => 'Charity', 'slug' => 'charity-' . uniqid(),
            'status' => 'approved', 'balance' => 0, 'auto_pay_enabled' => 1, 'created_at' => now(),
        ]);
    }

    private function member(float $balance): int
    {
        return (int) User::factory()->forTenant($this->testTenantId)
            ->create(['balance' => $balance, 'status' => 'active', 'is_approved' => true])->id;
    }

    private function approve(float $hours, string $date = '2026-12-01'): int
    {
        $log = (int) DB::table('vol_logs')->insertGetId([
            'tenant_id' => $this->testTenantId, 'user_id' => $this->volunteer, 'organization_id' => $this->org,
            'date_logged' => $date, 'hours' => $hours, 'status' => 'pending', 'created_at' => now(),
        ]);
        $this->assertTrue(VolunteerService::verifyHours($log, $this->owner, 'approve'));

        return $log;
    }

    private function balances(): array
    {
        return [
            (string) DB::table('users')->where('id', $this->volunteer)->value('balance'),
            (string) DB::table('vol_organizations')->where('id', $this->org)->value('balance'),
        ];
    }

    public function test_top_up_pays_owed_hours_once_and_reports_the_remaining_balance(): void
    {
        $log = $this->approve(2.5);
        $this->assertSame(['0.00', '0.00'], $this->balances());

        $result = VolOrgWalletService::depositFromUser($this->owner, $this->org, 4);

        $this->assertTrue($result['success']);
        $this->assertEquals(1.5, $result['new_balance']);
        $this->assertSame(['2.50', '1.50'], $this->balances());
        $this->assertSame(1, DB::table('vol_org_transactions')->where('vol_log_id', $log)->count());

        $this->assertSame(0, OwedVolunteerHoursService::settle($this->org));
        $this->assertFalse(VolOrgWalletService::payVolunteer($this->org, $this->volunteer, 1.0, 0, null, $log)['success']);
        $this->assertSame(['2.50', '1.50'], $this->balances());
    }

    public function test_confirmation_emails_do_not_hold_up_the_deposit(): void
    {
        \Illuminate\Support\Facades\Queue::fake([\App\Jobs\SendTenantEmailJob::class]);
        $this->approve(1);

        VolOrgWalletService::depositFromUser($this->owner, $this->org, 2);

        \Illuminate\Support\Facades\Queue::assertPushed(\App\Jobs\SendTenantEmailJob::class, 2);
    }

    public function test_oldest_hours_are_paid_first_and_the_rest_wait_for_the_next_top_up(): void
    {
        $first = $this->approve(3, '2026-12-01');
        $second = $this->approve(2, '2026-12-02');

        VolOrgWalletService::adminAdjustment($this->org, 4, $this->owner, 'grant');
        $this->assertSame(['3.00', '1.00'], $this->balances());
        $this->assertNull(DB::table('vol_logs')->where('id', $first)->value('payment_due_at'));
        $this->assertNotNull(DB::table('vol_logs')->where('id', $second)->value('payment_due_at'));

        VolOrgWalletService::adminAdjustment($this->org, 1, $this->owner, 'grant');
        $this->assertSame(['5.00', '0.00'], $this->balances());
    }

    private function pending(int $userId, float $hours): int
    {
        return (int) DB::table('vol_logs')->insertGetId([
            'tenant_id' => $this->testTenantId, 'user_id' => $userId, 'organization_id' => $this->org,
            'date_logged' => '2026-12-01', 'hours' => $hours, 'status' => 'pending', 'created_at' => now(),
        ]);
    }

    public function test_admin_panel_approval_pays_or_records_the_debt(): void
    {
        $admin = User::factory()->forTenant($this->testTenantId)->admin()->create();
        \Laravel\Sanctum\Sanctum::actingAs($admin);
        $verify = fn (int $log, string $action) => $this->apiPost("/v2/admin/volunteering/hours/{$log}/verify", ['action' => $action])->status();

        DB::table('vol_organizations')->where('id', $this->org)->update(['balance' => 2]);
        $paid = $this->pending($this->volunteer, 1.5);
        $this->assertSame(200, $verify($paid, 'approve'));
        $this->assertSame(['1.50', '0.50'], $this->balances());
        $this->assertSame(422, $verify($paid, 'decline'));

        $owed = $this->pending($this->volunteer, 2);
        $this->assertSame(200, $verify($owed, 'approve'));
        $this->assertSame(['1.50', '0.50'], $this->balances());
        foreach ([$this->volunteer, $this->owner] as $informed) {
            $this->assertTrue(DB::table('notifications')->where('user_id', $informed)->where('message', 'like', '%wallet doesn%')->exists());
        }
        VolOrgWalletService::adminAdjustment($this->org, 2, $this->owner, 'grant');
        $this->assertSame(['3.50', '0.50'], $this->balances());

        $this->assertSame(403, $verify($this->pending($admin->id, 0.5), 'approve'), 'own hours');
        $this->assertSame(200, $verify($this->pending($this->volunteer, 0.5), 'decline'));
        $this->assertSame(['3.50', '0.50'], $this->balances());
    }

    public function test_coordinator_cannot_approve_their_own_support_hours(): void
    {
        $coordinator = User::factory()->forTenant($this->testTenantId)->admin()->create(['balance' => 0]);
        DB::table('vol_organizations')->where('id', $this->org)->update(['balance' => 10]);
        $log = function (int $supporter) use ($coordinator): array {
            $relationship = (int) DB::table('caring_support_relationships')->insertGetId([
                'tenant_id' => $this->testTenantId, 'supporter_id' => $supporter, 'recipient_id' => $this->owner,
                'organization_id' => $this->org, 'title' => 'Weekly visit', 'frequency' => 'weekly', 'status' => 'active',
                'start_date' => '2026-12-01', 'created_at' => now(), 'updated_at' => now(),
            ]);

            return app(\App\Services\CaringSupportRelationshipService::class)->logHours(
                $this->testTenantId, $relationship, ['date' => '2026-12-01', 'hours' => 2], $coordinator->id
            )['log'];
        };

        $this->assertSame('pending', $log($coordinator->id)['status']);
        $this->assertEquals(10, DB::table('vol_organizations')->where('id', $this->org)->value('balance'));
        $this->assertSame('paid', $log($this->volunteer)['payment_result']);
        $this->assertSame(['2.00', '8.00'], $this->balances());
    }

    public function test_already_paid_entry_does_not_block_later_ones(): void
    {
        $first = $this->approve(1);
        $this->approve(2);
        DB::table('vol_organizations')->where('id', $this->org)->update(['balance' => 5]);
        // Simulate another top-up claiming the first entry after this one listed it.
        $raced = false;
        DB::listen(function ($query) use ($first, &$raced) {
            if (! $raced && str_contains($query->sql, 'payment_due_at` is not null')) {
                $raced = true;
                DB::table('vol_logs')->where('id', $first)->update(['payment_due_at' => null]);
            }
        });

        $this->assertSame(1, OwedVolunteerHoursService::settle($this->org));
        $this->assertTrue($raced);
        $this->assertSame(['2.00', '3.00'], $this->balances());
    }

    public function test_hours_approved_while_auto_pay_was_off_are_never_paid_later(): void
    {
        DB::table('vol_organizations')->where('id', $this->org)->update(['auto_pay_enabled' => 0]);
        $this->approve(2);
        DB::table('vol_organizations')->where('id', $this->org)->update(['auto_pay_enabled' => 1]);

        VolOrgWalletService::depositFromUser($this->owner, $this->org, 5);

        $this->assertSame(['0.00', '5.00'], $this->balances());
    }
}
