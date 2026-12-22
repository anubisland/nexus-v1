<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use App\Models\Listing;
use App\Models\User;
use App\Services\MatchApprovalWorkflowService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Tests\Laravel\TestCase;

class MatchApprovalWorkflowServiceTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Create a requesting user plus a listing owned by someone else.
     *
     * @return array{0:int,1:int} [requesting user id, listing id]
     */
    private function createUserAndForeignListing(): array
    {
        $user = User::factory()->forTenant($this->testTenantId)->create(['status' => 'active']);
        $owner = User::factory()->forTenant($this->testTenantId)->create(['status' => 'active']);
        $listing = Listing::factory()->forTenant($this->testTenantId)->create(['user_id' => $owner->id]);

        return [(int) $user->id, (int) $listing->id];
    }

    /** reviewed_by is a foreign key to users, so the reviewer must exist. */
    private function createReviewer(): int
    {
        return (int) User::factory()->forTenant($this->testTenantId)->create(['role' => 'admin'])->id;
    }

    private function createPendingApproval(): int
    {
        [$userId, $listingId] = $this->createUserAndForeignListing();
        $id = MatchApprovalWorkflowService::submitForApproval($userId, $listingId, ['match_score' => 80]);
        $this->assertIsInt($id);

        return $id;
    }

    public function test_submitForApproval_returns_id_on_success(): void
    {
        [$userId, $listingId] = $this->createUserAndForeignListing();

        $result = MatchApprovalWorkflowService::submitForApproval($userId, $listingId, ['match_score' => 80]);

        $this->assertIsInt($result);
        $row = DB::table('match_approvals')->where('id', $result)->first();
        $this->assertSame($this->testTenantId, (int) $row->tenant_id);
        $this->assertSame('pending', $row->status);
        $this->assertEquals(80, (float) $row->match_score);
    }

    public function test_submitForApproval_handles_duplicate(): void
    {
        [$userId, $listingId] = $this->createUserAndForeignListing();

        $this->assertIsInt(MatchApprovalWorkflowService::submitForApproval($userId, $listingId, []));
        // Second pending submission hits the unique_pending_match key
        $this->assertNull(MatchApprovalWorkflowService::submitForApproval($userId, $listingId, []));
    }

    public function test_approveMatch_returns_true_on_success(): void
    {
        $id = $this->createPendingApproval();

        $this->assertTrue(MatchApprovalWorkflowService::approveMatch($id, $this->createReviewer()));
        $this->assertSame('approved', DB::table('match_approvals')->where('id', $id)->value('status'));
    }

    public function test_rejectMatch_returns_true_on_success(): void
    {
        $id = $this->createPendingApproval();

        $this->assertTrue(MatchApprovalWorkflowService::rejectMatch($id, $this->createReviewer(), 'Not relevant'));
        $this->assertSame('rejected', DB::table('match_approvals')->where('id', $id)->value('status'));
    }

    public function test_bulkApprove_returns_affected_count(): void
    {
        $ids = [$this->createPendingApproval(), $this->createPendingApproval(), $this->createPendingApproval()];

        $this->assertSame(3, MatchApprovalWorkflowService::bulkApprove($ids, $this->createReviewer()));
    }


    public function test_submitForApproval_returns_null_for_self_match(): void
    {
        DB::shouldReceive('table')->with('listings')->andReturnSelf();
        DB::shouldReceive('where')->andReturnSelf();
        DB::shouldReceive('select')->andReturnSelf();
        DB::shouldReceive('first')->andReturn((object) ['user_id' => 10]);

        $result = MatchApprovalWorkflowService::submitForApproval(10, 1, []);
        $this->assertNull($result);
    }

    public function test_submitForApproval_returns_null_when_listing_not_found(): void
    {
        DB::shouldReceive('table')->with('listings')->andReturnSelf();
        DB::shouldReceive('where')->andReturnSelf();
        DB::shouldReceive('select')->andReturnSelf();
        DB::shouldReceive('first')->andReturn(null);

        Log::shouldReceive('warning')->once();

        $result = MatchApprovalWorkflowService::submitForApproval(10, 999, []);
        $this->assertNull($result);
    }

    public function test_approveMatch_returns_false_when_not_found(): void
    {
        DB::shouldReceive('table')->with('match_approvals')->andReturnSelf();
        DB::shouldReceive('where')->andReturnSelf();
        DB::shouldReceive('update')->andReturn(0);

        $this->assertFalse(MatchApprovalWorkflowService::approveMatch(999, 5));
    }

    public function test_bulkApprove_empty_ids_returns_zero(): void
    {
        $this->assertSame(0, MatchApprovalWorkflowService::bulkApprove([], 5));
    }

    public function test_bulkReject_empty_ids_returns_zero(): void
    {
        $this->assertSame(0, MatchApprovalWorkflowService::bulkReject([], 5));
    }

    public function test_getStatistics_returns_structure(): void
    {
        DB::shouldReceive('select')->andReturn(
            [(object) ['status' => 'pending', 'cnt' => 5], (object) ['status' => 'approved', 'cnt' => 10]],
        );
        DB::shouldReceive('selectOne')->andReturn((object) ['avg_hours' => 2.5]);
        DB::shouldReceive('select')->andReturn([]);

        $result = MatchApprovalWorkflowService::getStatistics(30);

        $this->assertArrayHasKey('total', $result);
        $this->assertArrayHasKey('pending', $result);
        $this->assertArrayHasKey('approval_rate', $result);
        $this->assertArrayHasKey('avg_review_hours', $result);
    }

    public function test_getStatistics_handles_error(): void
    {
        DB::shouldReceive('select')->andThrow(new \Exception('Error'));
        Log::shouldReceive('error')->once();

        $result = MatchApprovalWorkflowService::getStatistics();
        $this->assertSame(0, $result['total']);
    }
}
