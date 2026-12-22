<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace Tests\Laravel\Unit\Services;

use App\Models\Group;
use App\Models\User;
use App\Services\GroupApprovalWorkflowService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\Laravel\TestCase;

/**
 * GroupApprovalWorkflowService Tests
 *
 * Tests group creation approval workflow including
 * submission, approval, and rejection processes.
 * Fixtures are created per test inside a rolled-back transaction.
 */
class GroupApprovalWorkflowServiceTest extends TestCase
{
    use DatabaseTransactions;

    private int $userId;
    private int $groupId;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::factory()->forTenant($this->testTenantId)->create();
        $group = Group::factory()->forTenant($this->testTenantId)->create(['owner_id' => $user->id]);

        $this->userId = (int) $user->id;
        $this->groupId = (int) $group->id;
    }

    // ==========================================
    // Status Constants Tests
    // ==========================================

    public function testStatusConstantsExist(): void
    {
        $this->assertEquals('pending', GroupApprovalWorkflowService::STATUS_PENDING);
        $this->assertEquals('approved', GroupApprovalWorkflowService::STATUS_APPROVED);
        $this->assertEquals('rejected', GroupApprovalWorkflowService::STATUS_REJECTED);
        $this->assertEquals('changes_requested', GroupApprovalWorkflowService::STATUS_CHANGES_REQUESTED);
    }

    // ==========================================
    // Submit For Approval Tests
    // ==========================================

    public function testSubmitForApprovalReturnsRequestId(): void
    {
        $requestId = GroupApprovalWorkflowService::submitForApproval(
            $this->groupId,
            $this->userId,
            'Please approve this group'
        );

        $this->assertNotNull($requestId);
        $this->assertIsNumeric($requestId);
    }

    public function testSubmitForApprovalCreatesRequest(): void
    {
        $requestId = GroupApprovalWorkflowService::submitForApproval(
            $this->groupId,
            $this->userId,
            'Test notes'
        );

        // Verify request was created with pending status
        $status = DB::table('group_approval_requests')->where('id', $requestId)->value('status');
        $this->assertEquals('pending', $status);
    }

    public function testSubmitForApprovalPreventsDuplicates(): void
    {
        $requestId1 = GroupApprovalWorkflowService::submitForApproval(
            $this->groupId,
            $this->userId
        );

        $requestId2 = GroupApprovalWorkflowService::submitForApproval(
            $this->groupId,
            $this->userId
        );

        // Should return the same ID (existing pending request)
        $this->assertEquals($requestId1, $requestId2);
    }

    // ==========================================
    // Get Request Tests
    // ==========================================

    public function testGetRequestReturnsValidStructure(): void
    {
        $requestId = GroupApprovalWorkflowService::submitForApproval(
            $this->groupId,
            $this->userId
        );

        $request = GroupApprovalWorkflowService::getRequest($requestId);

        $this->assertNotEmpty($request);
        $this->assertArrayHasKey('group_id', $request);
        $this->assertArrayHasKey('submitted_by', $request);
        $this->assertArrayHasKey('status', $request);
    }

    // ==========================================
    // Approve/Reject Tests
    // ==========================================

    public function testApproveGroupChangesRequestStatus(): void
    {
        $requestId = GroupApprovalWorkflowService::submitForApproval(
            $this->groupId,
            $this->userId
        );

        $result = GroupApprovalWorkflowService::approveGroup(
            $requestId,
            $this->userId,
            'Approved!'
        );

        $this->assertTrue($result);

        // Verify request status changed to approved
        $request = GroupApprovalWorkflowService::getRequest($requestId);
        $this->assertEquals('approved', $request['status']);
    }

    public function testApproveGroupReturnsFalseForInvalidId(): void
    {
        $result = GroupApprovalWorkflowService::approveGroup(999999, $this->userId);
        $this->assertFalse($result);
    }

    public function testRejectGroupChangesRequestStatus(): void
    {
        $requestId = GroupApprovalWorkflowService::submitForApproval(
            $this->groupId,
            $this->userId
        );

        $result = GroupApprovalWorkflowService::rejectGroup(
            $requestId,
            $this->userId,
            'Needs changes'
        );

        $this->assertTrue($result);

        // Verify request status changed to rejected
        $request = GroupApprovalWorkflowService::getRequest($requestId);
        $this->assertEquals('rejected', $request['status']);
    }
}
