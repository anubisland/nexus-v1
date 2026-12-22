<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use App\Models\User;
use App\Services\NotificationDispatcher;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\Laravel\TestCase;

/**
 * NotificationDispatcher runs against the real test DB: Notification is an
 * Eloquent model (not a facade), so its static createNotification() cannot be
 * stubbed with shouldReceive().
 */
class NotificationDispatcherTest extends TestCase
{
    use DatabaseTransactions;

    private function recipient(?string $globalFrequency): int
    {
        $user = User::factory()->forTenant($this->testTenantId)->create();

        if ($globalFrequency !== null) {
            DB::table('notification_settings')->insert([
                'user_id' => $user->id,
                'context_type' => 'global',
                'context_id' => null,
                'frequency' => $globalFrequency,
            ]);
        }

        return (int) $user->id;
    }

    private function queuedFor(int $userId): \Illuminate\Support\Collection
    {
        return DB::table('notification_queue')->where('user_id', $userId)->get();
    }

    public function test_dispatch_always_creates_in_app_notification(): void
    {
        $userId = $this->recipient('off');

        NotificationDispatcher::dispatch(
            $userId, 'global', null, 'new_topic', 'Test message', '/test', '<p>Test</p>'
        );

        $this->assertDatabaseHas('notifications', [
            'user_id' => $userId,
            'tenant_id' => $this->testTenantId,
            'message' => 'Test message',
            'link' => '/test',
            'type' => 'new_topic',
        ]);
    }

    public function test_dispatch_off_frequency_skips_email(): void
    {
        $userId = $this->recipient('off');

        NotificationDispatcher::dispatch(
            $userId, 'global', null, 'new_reply', 'Reply msg', '/reply', null
        );

        $this->assertDatabaseHas('notifications', ['user_id' => $userId, 'type' => 'new_reply']);
        $this->assertCount(0, $this->queuedFor($userId));
    }

    public function test_dispatch_organizer_rule_defaults_to_instant(): void
    {
        // No explicit setting for this user. A 'global' lookup always falls back to the
        // tenant default ('daily'), so use a thread with no parent group: the settings
        // lookup yields null and the organizer rule must turn that into 'instant'.
        $userId = $this->recipient(null);

        NotificationDispatcher::dispatch(
            $userId, 'thread', 999999999, 'new_topic', 'Organizer msg', '/topic', '<p>HTML</p>', true
        );

        $queued = $this->queuedFor($userId);
        $this->assertCount(1, $queued);
        $this->assertSame('instant', $queued->first()->frequency);
    }
}
