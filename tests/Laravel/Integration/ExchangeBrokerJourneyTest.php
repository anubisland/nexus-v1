<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Integration;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\Laravel\TestCase;

/**
 * Integration test: exchange request -> provider accepts -> broker
 * approves -> work done -> both confirm -> hours are credited.
 *
 * Broker approval is forced through tenant config
 * (require_broker_approval, no low-risk auto-approve), so every step
 * is deterministic rather than conditional on environment config.
 */
class ExchangeBrokerJourneyTest extends TestCase
{
    use DatabaseTransactions;

    private User $provider;
    private User $requester;
    private User $broker;
    private Listing $listing;

    protected function setUp(): void
    {
        parent::setUp();

        DB::table('tenants')->where('id', $this->testTenantId)->update([
            'configuration' => json_encode(['broker_controls' => ['exchange_workflow' => [
                'enabled'                 => true,
                'require_broker_approval' => true,
                'auto_approve_low_risk'   => false,
            ]]]),
        ]);

        $member = ['status' => 'active', 'is_approved' => true];
        $this->provider = User::factory()->forTenant($this->testTenantId)->create($member + ['balance' => 0.00]);
        $this->requester = User::factory()->forTenant($this->testTenantId)->create($member + ['balance' => 5.00]);
        $this->broker = User::factory()->forTenant($this->testTenantId)->admin()->create();

        $this->listing = Listing::factory()->forTenant($this->testTenantId)->offer()->create([
            'user_id' => $this->provider->id,
            'title'   => 'Garden help',
        ]);
    }

    private function balanceOf(User $user): float
    {
        return (float) DB::table('users')->where('id', $user->id)->value('balance');
    }

    private function statusOf(int $exchangeId): string
    {
        return (string) DB::table('exchange_requests')->where('id', $exchangeId)->value('status');
    }

    private function requestAndAccept(float $hours): int
    {
        Sanctum::actingAs($this->requester, ['*']);
        $create = $this->apiPost('/v2/exchanges', [
            'listing_id'     => $this->listing->id,
            'proposed_hours' => $hours,
            'message'        => 'Could you help on Saturday?',
        ]);
        $create->assertStatus(201);
        $exchangeId = (int) $create->json('data.id');
        $this->assertSame('pending_provider', $this->statusOf($exchangeId));

        Sanctum::actingAs($this->provider, ['*']);
        $this->apiPost("/v2/exchanges/{$exchangeId}/accept")->assertStatus(200);
        $this->assertSame('pending_broker', $this->statusOf($exchangeId));

        return $exchangeId;
    }

    public function test_broker_approved_exchange_credits_hours_on_completion(): void
    {
        $exchangeId = $this->requestAndAccept(2.0);

        // Work cannot start before the broker signs off.
        $this->apiPost("/v2/exchanges/{$exchangeId}/start")->assertStatus(400);

        Sanctum::actingAs($this->broker, ['*']);
        $this->apiPost("/v2/admin/broker/exchanges/{$exchangeId}/approve", ['notes' => 'OK'])
            ->assertStatus(200);
        $this->assertSame('accepted', $this->statusOf($exchangeId));

        Sanctum::actingAs($this->provider, ['*']);
        $this->apiPost("/v2/exchanges/{$exchangeId}/start")->assertStatus(200);
        $this->apiPost("/v2/exchanges/{$exchangeId}/complete")->assertStatus(200);
        $this->apiPost("/v2/exchanges/{$exchangeId}/confirm", ['hours' => 2.0])->assertStatus(200);

        // Nothing moves until both parties have confirmed.
        $this->assertEqualsWithDelta(0.0, $this->balanceOf($this->provider), 0.001);

        Sanctum::actingAs($this->requester, ['*']);
        $this->apiPost("/v2/exchanges/{$exchangeId}/confirm", ['hours' => 2.0])->assertStatus(200);

        $this->assertSame('completed', $this->statusOf($exchangeId));
        $this->assertEqualsWithDelta(2.0, $this->balanceOf($this->provider), 0.001);
        $this->assertEqualsWithDelta(3.0, $this->balanceOf($this->requester), 0.001);
        $this->assertDatabaseHas('transactions', [
            'tenant_id'        => $this->testTenantId,
            'sender_id'        => $this->requester->id,
            'receiver_id'      => $this->provider->id,
            'amount'           => 2.0,
            'transaction_type' => 'exchange',
        ]);
    }

    public function test_broker_rejected_exchange_is_cancelled_and_moves_no_credits(): void
    {
        $exchangeId = $this->requestAndAccept(2.0);

        Sanctum::actingAs($this->broker, ['*']);
        $this->apiPost("/v2/admin/broker/exchanges/{$exchangeId}/reject", ['reason' => 'Not suitable'])
            ->assertStatus(200);

        $this->assertSame('cancelled', $this->statusOf($exchangeId));
        $this->assertEqualsWithDelta(0.0, $this->balanceOf($this->provider), 0.001);
        $this->assertEqualsWithDelta(5.0, $this->balanceOf($this->requester), 0.001);
    }

    public function test_requester_cannot_approve_their_own_exchange(): void
    {
        $exchangeId = $this->requestAndAccept(2.0);

        Sanctum::actingAs($this->requester, ['*']);
        $response = $this->apiPost("/v2/admin/broker/exchanges/{$exchangeId}/approve");

        $this->assertContains($response->getStatusCode(), [401, 403]);
        $this->assertSame('pending_broker', $this->statusOf($exchangeId));
    }

    public function test_broker_from_another_tenant_cannot_approve(): void
    {
        $exchangeId = $this->requestAndAccept(2.0);
        $otherBroker = User::factory()->forTenant(999)->admin()->create();

        \App\Core\TenantContext::setById(999);
        Sanctum::actingAs($otherBroker, ['*']);
        $response = $this->withHeaders(['X-Tenant-ID' => '999'])
            ->postJson("/api/v2/admin/broker/exchanges/{$exchangeId}/approve", ['notes' => '']);
        \App\Core\TenantContext::setById($this->testTenantId);

        $this->assertContains($response->getStatusCode(), [403, 404]);
        $this->assertSame('pending_broker', $this->statusOf($exchangeId));
    }
}
