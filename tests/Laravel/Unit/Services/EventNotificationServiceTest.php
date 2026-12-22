<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use Tests\Laravel\TestCase;
use App\Services\EventNotificationService;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Mockery;

/**
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class EventNotificationServiceTest extends TestCase
{
    private EventNotificationService $service;
    private $notificationAlias;

    protected function setUp(): void
    {
        parent::setUp();
        $this->notificationAlias = Mockery::mock('alias:' . Notification::class);
        $this->service = new EventNotificationService();
    }

    // =========================================================================
    // notifyAttendees()
    // =========================================================================

    public function test_notifyAttendees_returns_zero_when_event_not_found(): void
    {
        DB::shouldReceive('table->where->where->select->first')->andReturn(null);

        $result = $this->service->notifyAttendees(2, 999, 'Hello');
        $this->assertEquals(0, $result);
    }

    public function test_notifyAttendees_returns_zero_when_no_attendees(): void
    {
        $event = (object) ['id' => 1, 'title' => 'Test Event', 'user_id' => 10];
        DB::shouldReceive('table->where->where->select->first')->andReturn($event);
        DB::shouldReceive('table->where->where->whereIn->distinct->pluck->map->all')->andReturn([]);

        $result = $this->service->notifyAttendees(2, 1, 'Hello');
        $this->assertEquals(0, $result);
    }

    public function test_notifyAttendees_skips_organizer(): void
    {
        // The service now joins event_rsvps to users, so use real rows.
        DB::beginTransaction();
        try {
            [$eventId, $organizerId] = $this->createEventWithOrganizer();
            $this->addRsvp($eventId, $organizerId, 'going');
            $this->addRsvp($eventId, $this->createUserId(), 'going');
            $this->addRsvp($eventId, $this->createUserId(), 'interested');

            $this->notificationAlias->shouldReceive('create')->twice(); // organizer skipped

            $result = $this->service->notifyAttendees($this->testTenantId, $eventId, 'Event updated');
            $this->assertEquals(2, $result);
        } finally {
            DB::rollBack();
        }
    }

    public function test_notifyAttendees_catches_exceptions(): void
    {
        DB::shouldReceive('table->where->where->select->first')
            ->andThrow(new \Exception('DB error'));
        Log::shouldReceive('error')->once();

        $result = $this->service->notifyAttendees(2, 1, 'Hello');
        $this->assertEquals(0, $result);
    }

    // =========================================================================
    // notifyCancellation()
    // =========================================================================

    public function test_notifyCancellation_returns_zero_when_event_not_found(): void
    {
        DB::shouldReceive('table->where->where->select->first')->andReturn(null);

        $result = $this->service->notifyCancellation(2, 999);
        $this->assertEquals(0, $result);
    }

    public function test_notifyCancellation_notifies_rsvp_and_waitlisted_users(): void
    {
        DB::beginTransaction();
        try {
            [$eventId] = $this->createEventWithOrganizer();
            $this->addRsvp($eventId, $this->createUserId(), 'going');
            $this->addRsvp($eventId, $this->createUserId(), 'interested');
            $this->addWaitlist($eventId, $this->createUserId());

            $this->notificationAlias->shouldReceive('create')->times(3);

            $result = $this->service->notifyCancellation($this->testTenantId, $eventId, 'Weather issues');
            $this->assertEquals(3, $result);
        } finally {
            DB::rollBack();
        }
    }

    public function test_notifyCancellation_includes_reason_in_message(): void
    {
        DB::beginTransaction();
        try {
            [$eventId] = $this->createEventWithOrganizer();
            $this->addRsvp($eventId, $this->createUserId(), 'going');

            $expectedReason = __('notifications.event_cancelled_reason', ['reason' => 'Weather']);
            $this->notificationAlias->shouldReceive('create')
                ->withArgs(function ($args) use ($expectedReason) {
                    return str_contains($args['message'], $expectedReason);
                })
                ->once();

            $this->service->notifyCancellation($this->testTenantId, $eventId, 'Weather');
        } finally {
            DB::rollBack();
        }
    }

    // =========================================================================
    // notifyRsvp()
    // =========================================================================

    public function test_notifyRsvp_ignores_non_going_or_interested_status(): void
    {
        $this->notificationAlias->shouldReceive('create')->never();

        $this->service->notifyRsvp(1, 5, 'declined');
    }

    public function test_notifyRsvp_does_not_notify_self_rsvp(): void
    {
        $event = (object) ['id' => 1, 'title' => 'Test', 'user_id' => 5];
        DB::shouldReceive('table->where->where->select->first')->andReturn($event);

        $this->notificationAlias->shouldReceive('create')->never();

        $this->service->notifyRsvp(1, 5, 'going'); // user 5 is the organizer
    }

    // =========================================================================
    // notifyEventUpdated()
    // =========================================================================

    public function test_notifyEventUpdated_ignores_non_meaningful_changes(): void
    {
        DB::shouldReceive('table')->never();

        $this->service->notifyEventUpdated(1, ['description' => 'Updated desc']);
    }

    public function test_notifyEventUpdated_notifies_on_time_change(): void
    {
        DB::beginTransaction();
        try {
            [$eventId] = $this->createEventWithOrganizer();
            $this->addRsvp($eventId, $this->createUserId(), 'going');
            $this->addRsvp($eventId, $this->createUserId(), 'interested');

            $this->notificationAlias->shouldReceive('create')->twice();

            $this->service->notifyEventUpdated($eventId, ['start_time' => '2026-04-01 14:00']);
        } finally {
            DB::rollBack();
        }
    }

    // =========================================================================
    // Real-DB fixtures (used inside a manually rolled-back transaction)
    // =========================================================================

    private function createUserId(): int
    {
        return \App\Models\User::factory()->forTenant($this->testTenantId)->create()->id;
    }

    /** @return array{0:int,1:int} [eventId, organizerId] */
    private function createEventWithOrganizer(): array
    {
        $organizerId = $this->createUserId();
        $event = \App\Models\Event::factory()->forTenant($this->testTenantId)->create([
            'user_id' => $organizerId,
            'title'   => 'Test Event',
        ]);

        return [(int) $event->id, $organizerId];
    }

    private function addRsvp(int $eventId, int $userId, string $status): void
    {
        DB::table('event_rsvps')->insert([
            'tenant_id' => $this->testTenantId,
            'event_id'  => $eventId,
            'user_id'   => $userId,
            'status'    => $status,
        ]);
    }

    private function addWaitlist(int $eventId, int $userId): void
    {
        DB::table('event_waitlist')->insert([
            'tenant_id' => $this->testTenantId,
            'event_id'  => $eventId,
            'user_id'   => $userId,
            'position'  => 1,
            'status'    => 'waiting',
        ]);
    }
}
