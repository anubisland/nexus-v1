<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use App\Models\User;
use Tests\Laravel\TestCase;
use App\Services\FederatedMessageService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

/**
 * Runs against the real test DB: the service chains several tenant-scoped
 * query-builder calls per method, which chained facade mocks cannot follow.
 */
class FederatedMessageServiceTest extends TestCase
{
    use DatabaseTransactions;

    private function member(int $tenantId, array $overrides = []): User
    {
        return User::factory()->forTenant($tenantId)->create(array_merge(['status' => 'active'], $overrides));
    }

    private function federationSettings(int $userId, bool $optIn, bool $messaging): void
    {
        DB::table('federation_user_settings')->insert([
            'user_id' => $userId,
            'federation_optin' => $optIn ? 1 : 0,
            'messaging_enabled_federated' => $messaging ? 1 : 0,
        ]);
    }

    // =========================================================================
    // sendMessage()
    // =========================================================================

    public function test_sendMessage_fails_when_sender_not_found(): void
    {
        $result = FederatedMessageService::sendMessage(999999999, 1, 2, 'Hi', 'Body');
        $this->assertFalse($result['success']);
        $this->assertEquals('Sender not found', $result['error']);
    }

    public function test_sendMessage_fails_when_receiver_not_found(): void
    {
        $sender = $this->member($this->testTenantId);

        $result = FederatedMessageService::sendMessage($sender->id, 999999999, 999, 'Hi', 'Body');
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Receiver not found', $result['error']);
    }

    public function test_sendMessage_fails_when_sender_not_opted_in(): void
    {
        $sender = $this->member($this->testTenantId);
        $receiver = $this->member(999);
        $this->federationSettings($sender->id, false, false);

        $result = FederatedMessageService::sendMessage($sender->id, $receiver->id, 999, 'Hi', 'Body');
        $this->assertFalse($result['success']);
        $this->assertStringContainsString('federated messaging', $result['error']);
    }

    // =========================================================================
    // getUnreadCount()
    // =========================================================================

    public function test_getUnreadCount_returns_integer(): void
    {
        $receiver = $this->member($this->testTenantId);
        foreach (['pending', 'delivered', 'unread', 'read'] as $status) {
            DB::table('federation_messages')->insert([
                'sender_tenant_id' => 999,
                'sender_user_id' => 1,
                'receiver_tenant_id' => $this->testTenantId,
                'receiver_user_id' => $receiver->id,
                'body' => 'Body',
                'direction' => 'inbound',
                'status' => $status,
            ]);
        }

        // 'read' messages are not unread
        $this->assertSame(3, FederatedMessageService::getUnreadCount($receiver->id));
    }

    public function test_getUnreadCount_returns_zero_on_error(): void
    {
        DB::shouldReceive('table')->andThrow(new \Exception('error'));

        $this->assertEquals(0, FederatedMessageService::getUnreadCount(1));
    }

    // =========================================================================
    // storeExternalMessage()
    // =========================================================================

    public function test_storeExternalMessage_fails_when_receiver_not_found(): void
    {
        $result = FederatedMessageService::storeExternalMessage(999999999, 1, 2, 'Sender', 'Partner', 'Subject', 'Body');
        $this->assertFalse($result['success']);
    }

    public function test_storeExternalMessage_succeeds(): void
    {
        $receiver = $this->member($this->testTenantId);
        $this->federationSettings($receiver->id, true, true);

        $result = FederatedMessageService::storeExternalMessage($receiver->id, 5, 100, 'Sender Name', 'Partner Name', 'Subject', 'Body');

        $this->assertTrue($result['success']);
        $this->assertDatabaseHas('federation_messages', [
            'id' => $result['message_id'],
            'receiver_user_id' => $receiver->id,
            'receiver_tenant_id' => $this->testTenantId,
            'direction' => 'inbound',
            'external_partner_id' => 5,
        ]);
    }
}
