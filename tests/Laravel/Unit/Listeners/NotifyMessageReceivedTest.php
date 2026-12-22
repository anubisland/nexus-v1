<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Listeners;

use App\Events\MessageSent;
use App\Listeners\NotifyMessageReceived;
use App\Models\Message;
use App\Models\User;
use App\Services\NotificationDispatcher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\Laravel\TestCase;

/**
 * @runInSeparateProcess
 * @preserveGlobalState disabled
 */
class NotifyMessageReceivedTest extends TestCase
{
    public function test_implements_should_queue(): void
    {
        $this->assertTrue(
            in_array(ShouldQueue::class, class_implements(NotifyMessageReceived::class))
        );
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_handle_dispatches_notification_to_recipients(): void
    {
        // Direct messages are 1-to-1: the recipient is message->receiver_id.
        // NotificationDispatcher must be aliased before anything autoloads it.
        $dispatcher = Mockery::mock('alias:' . NotificationDispatcher::class);

        DB::beginTransaction();
        try {
            $sender = User::factory()->forTenant($this->testTenantId)->create(['first_name' => 'Bob']);
            $receiver = User::factory()->forTenant($this->testTenantId)->create();

            $message = new Message();
            $message->id = 1;
            $message->receiver_id = $receiver->id;
            $message->body = 'Hello';

            $dispatcher->shouldReceive('dispatch')
                ->once()
                ->with(
                    $receiver->id,
                    'global',
                    null,
                    'new_message',
                    Mockery::type('string'),
                    '/messages/' . $sender->id,
                    Mockery::type('string')
                );

            $event = new MessageSent($message, $sender, 42, $this->testTenantId);
            (new NotifyMessageReceived())->handle($event);
        } finally {
            DB::rollBack();
        }
    }

    public function test_handle_catches_exceptions_and_logs_error(): void
    {
        $sender = new User();
        $sender->id = 10;
        $sender->first_name = 'Bob';

        $message = new Message();
        $event = new MessageSent($message, $sender, 42, 2);

        DB::shouldReceive('table')
            ->andThrow(new \RuntimeException('DB error'));

        Log::shouldReceive('error')
            ->once()
            ->with('NotifyMessageReceived listener failed', Mockery::type('array'));

        $listener = new NotifyMessageReceived();
        $listener->handle($event);
    }
}
