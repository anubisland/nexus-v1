<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use App\Models\Goal;
use App\Models\User;
use App\Services\GoalProgressService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\Laravel\TestCase;

/**
 * GoalProgressService validates goal ownership via Goal::findOrFail (tenant
 * scoped), so these tests use real goal rows instead of DB facade mocks.
 */
class GoalProgressServiceTest extends TestCase
{
    use DatabaseTransactions;

    private GoalProgressService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new GoalProgressService();
    }

    private function createGoalWithHistory(array $eventTypes): int
    {
        $user = User::factory()->forTenant($this->testTenantId)->create();
        $goal = Goal::factory()->forTenant($this->testTenantId)->create(['user_id' => $user->id]);

        foreach ($eventTypes as $type) {
            DB::table('goal_progress_history')->insert([
                'goal_id'     => $goal->id,
                'tenant_id'   => $this->testTenantId,
                'event_type'  => $type,
                'description' => 'test ' . $type,
            ]);
        }

        return (int) $goal->id;
    }

    public function test_getProgressHistory_returns_expected_structure(): void
    {
        $goalId = $this->createGoalWithHistory(['created', 'checkin', 'checkin']);

        $result = $this->service->getProgressHistory($goalId, ['limit' => 2]);

        $this->assertCount(2, $result['items']);
        $this->assertTrue($result['has_more']);
        $this->assertNotNull($result['cursor']);
        $this->assertSame('checkin', $result['items'][0]['type']);

        $next = $this->service->getProgressHistory($goalId, ['limit' => 2, 'cursor' => $result['cursor']]);
        $this->assertCount(1, $next['items']);
        $this->assertFalse($next['has_more']);
        $this->assertNull($next['cursor']);
    }

    public function test_getSummary_returns_expected_structure(): void
    {
        $goalId = $this->createGoalWithHistory(['checkin', 'checkin', 'checkin', 'milestone', 'milestone']);

        $result = $this->service->getSummary($goalId);

        $this->assertEquals(5, $result['total_events']);
        $this->assertEquals(3, $result['events_by_type']['checkin']);
        $this->assertEquals(2, $result['events_by_type']['milestone']);
    }

    public function test_getSummary_throws_for_unknown_goal(): void
    {
        $this->expectException(ModelNotFoundException::class);
        $this->service->getSummary(999999999);
    }
}
