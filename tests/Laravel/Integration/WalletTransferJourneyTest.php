<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Integration;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\Laravel\TestCase;

/**
 * Integration test: member-to-member time-credit transfer.
 *
 * Asserts the money actually moves (both balances and the ledger row),
 * and that rejected transfers leave every balance untouched.
 */
class WalletTransferJourneyTest extends TestCase
{
    use DatabaseTransactions;

    private User $sender;
    private User $recipient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sender = User::factory()->forTenant($this->testTenantId)->create([
            'balance' => 10.00, 'status' => 'active', 'is_approved' => true,
        ]);
        $this->recipient = User::factory()->forTenant($this->testTenantId)->create([
            'balance' => 5.00, 'status' => 'active', 'is_approved' => true,
        ]);

        Sanctum::actingAs($this->sender, ['*']);
    }

    private function balanceOf(int $userId): float
    {
        return (float) DB::table('users')->where('id', $userId)->value('balance');
    }

    public function test_transfer_moves_credits_between_both_members(): void
    {
        $response = $this->apiPost('/v2/wallet/transfer', [
            'recipient'   => $this->recipient->id,
            'amount'      => 3,
            'description' => 'Thanks for the help',
        ]);

        $response->assertStatus(201);
        $this->assertEqualsWithDelta(7.0, $this->balanceOf($this->sender->id), 0.001);
        $this->assertEqualsWithDelta(8.0, $this->balanceOf($this->recipient->id), 0.001);

        $this->assertDatabaseHas('transactions', [
            'tenant_id'   => $this->testTenantId,
            'sender_id'   => $this->sender->id,
            'receiver_id' => $this->recipient->id,
            'amount'      => 3,
        ]);
    }

    public function test_cannot_overdraw_and_balances_are_unchanged(): void
    {
        $response = $this->apiPost('/v2/wallet/transfer', [
            'recipient' => $this->recipient->id,
            'amount'    => 11,
        ]);

        $response->assertStatus(400);
        $this->assertEqualsWithDelta(10.0, $this->balanceOf($this->sender->id), 0.001);
        $this->assertEqualsWithDelta(5.0, $this->balanceOf($this->recipient->id), 0.001);
        $this->assertDatabaseMissing('transactions', ['sender_id' => $this->sender->id]);
    }

    public function test_cannot_transfer_to_self_and_balance_is_unchanged(): void
    {
        $response = $this->apiPost('/v2/wallet/transfer', [
            'recipient' => $this->sender->id,
            'amount'    => 1.0,
        ]);

        $response->assertStatus(400);
        $this->assertEqualsWithDelta(10.0, $this->balanceOf($this->sender->id), 0.001);
        $this->assertDatabaseMissing('transactions', ['sender_id' => $this->sender->id]);
    }

    public function test_cannot_transfer_to_member_of_another_tenant(): void
    {
        $outsider = User::factory()->forTenant(999)->create([
            'balance' => 3.00, 'status' => 'active', 'is_approved' => true,
        ]);

        $byId = $this->apiPost('/v2/wallet/transfer', [
            'recipient' => $outsider->id,
            'amount'    => 1.0,
        ]);
        $byEmail = $this->apiPost('/v2/wallet/transfer', [
            'recipient' => $outsider->email,
            'amount'    => 1.0,
        ]);

        $byId->assertStatus(404);
        $byEmail->assertStatus(404);
        $this->assertEqualsWithDelta(10.0, $this->balanceOf($this->sender->id), 0.001);
        $this->assertEqualsWithDelta(3.0, $this->balanceOf($outsider->id), 0.001);
        $this->assertDatabaseMissing('transactions', ['receiver_id' => $outsider->id]);
    }

    public function test_zero_and_negative_amounts_are_rejected(): void
    {
        foreach ([0, -1] as $amount) {
            $response = $this->apiPost('/v2/wallet/transfer', [
                'recipient' => $this->recipient->id,
                'amount'    => $amount,
            ]);

            $response->assertStatus(400);
        }

        $this->assertEqualsWithDelta(10.0, $this->balanceOf($this->sender->id), 0.001);
        $this->assertEqualsWithDelta(5.0, $this->balanceOf($this->recipient->id), 0.001);
    }

    public function test_fractional_amount_moves_exactly_and_creates_no_credits(): void
    {
        // Before DECIMAL balances (PLAN 3.6), 2.5h debited 2 and credited 3.
        $response = $this->apiPost('/v2/wallet/transfer', [
            'recipient' => $this->recipient->id,
            'amount'    => 2.5,
        ]);

        $response->assertSuccessful();
        $this->assertSame('7.50', $this->rawBalance($this->sender->id));
        $this->assertSame('7.50', $this->rawBalance($this->recipient->id));
        $this->assertSame('2.50', (string) DB::table('transactions')
            ->where('sender_id', $this->sender->id)->value('amount'));
    }

    public function test_more_than_two_decimals_is_rejected(): void
    {
        $response = $this->apiPost('/v2/wallet/transfer', [
            'recipient' => $this->recipient->id,
            'amount'    => 0.001,
        ]);

        $response->assertStatus(400);
        $this->assertSame('10.00', $this->rawBalance($this->sender->id));
        $this->assertSame('5.00', $this->rawBalance($this->recipient->id));
    }

    private function rawBalance(int $userId): string
    {
        return (string) DB::table('users')->where('id', $userId)->value('balance');
    }
}
