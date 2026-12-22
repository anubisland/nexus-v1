<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Listeners;

use App\Core\TenantContext;
use App\Events\UserRegistered;
use App\Listeners\SendWelcomeNotification;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\Laravel\TestCase;

/**
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class SendWelcomeNotificationTest extends TestCase
{
    public function test_implements_should_queue(): void
    {
        $this->assertTrue(
            in_array(ShouldQueue::class, class_implements(SendWelcomeNotification::class))
        );
    }

    public function test_handle_creates_notification_and_sends_email(): void
    {
        $tenantId = $this->testTenantId;

        $user = new User();
        $user->id = 42;
        $user->first_name = 'Alice';
        $user->email = 'alice@example.com';
        $user->status = 'active';
        $user->email_verified_at = now(); // active user → generic welcome (no token write)

        $event = new UserRegistered($user, $tenantId);

        // Mock Notification::create
        $notificationMock = Mockery::mock('alias:' . Notification::class);
        $notificationMock->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($data) use ($tenantId) {
                return $data['tenant_id'] === $tenantId
                    && $data['user_id'] === 42
                    && $data['type'] === 'welcome'
                    && $data['link'] === '/feed'
                    && $data['is_read'] === false;
            }));

        // The listener sets the real tenant context; read the name it will use.
        TenantContext::setById($tenantId);
        $tenantName = TenantContext::get()['name'] ?? 'Project NEXUS';

        $mailer = $this->mockMailer();
        $mailer->shouldReceive('send')
            ->once()
            ->with(
                'alice@example.com',
                Mockery::on(fn ($subject) => is_string($subject) && str_contains($subject, $tenantName)),
                Mockery::type('string')
            )
            ->andReturn(true);

        $listener = new SendWelcomeNotification();
        $listener->handle($event);
    }

    public function test_handle_skips_email_when_no_email_provided(): void
    {
        $user = new User();
        $user->id = 42;
        $user->first_name = 'Alice';
        $user->email = null;

        $event = new UserRegistered($user, $this->testTenantId);

        $notificationMock = Mockery::mock('alias:' . Notification::class);
        $notificationMock->shouldReceive('create')->once();

        // Mailer must NOT be used
        $this->mockMailer()->shouldNotReceive('send');

        $listener = new SendWelcomeNotification();
        $listener->handle($event);
    }

    /** Replace Mailer::forCurrentTenant() with a mock mailer instance. */
    private function mockMailer(): \Mockery\MockInterface
    {
        $mailer = Mockery::mock();
        Mockery::mock('alias:' . \App\Core\Mailer::class)
            ->shouldReceive('forCurrentTenant')
            ->andReturn($mailer);

        return $mailer;
    }

    public function test_handle_catches_exceptions_and_logs_error(): void
    {
        $user = new User();
        $user->id = 42;

        $event = new UserRegistered($user, 2);

        $notificationMock = Mockery::mock('alias:' . Notification::class);
        $notificationMock->shouldReceive('create')
            ->andThrow(new \RuntimeException('DB error'));

        Log::shouldReceive('error')
            ->once()
            ->with('SendWelcomeNotification listener failed', Mockery::type('array'));

        $listener = new SendWelcomeNotification();
        $listener->handle($event);
    }
}
