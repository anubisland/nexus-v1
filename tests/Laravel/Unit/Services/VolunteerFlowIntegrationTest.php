<?php
// Copyright (c) 2024-2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace Tests\Laravel\Unit\Services;

use Tests\Laravel\TestCase;
use App\Core\TenantContext;
use App\Services\ShiftSwapService;
use App\Services\ShiftWaitlistService;
use App\Services\VolunteerCheckInService;
use App\Services\VolunteerService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

/**
 * VolunteerFlowIntegrationTest
 *
 * End-to-end integration tests spanning multiple volunteer services.
 * Each test exercises a realistic multi-step user journey.
 */
class VolunteerFlowIntegrationTest extends \Tests\Laravel\TestCase
{
    use DatabaseTransactions;

    private const TENANT_ID = 2;

    protected function setUp(): void
    {
        parent::setUp();
        TenantContext::setById(self::TENANT_ID);
    }

    // ==========================================
    // Full lifecycle: create opp -> apply -> approve -> log hours -> summary
    // ==========================================

    public function testFullLifecycleCreateOppApplyApproveLogHours(): void
    {
        $this->requireTables(['vol_organizations', 'vol_opportunities', 'vol_applications', 'vol_logs']);

        $ownerId  = $this->createUser('lifecycle-owner');
        $userId   = $this->createUser('lifecycle-volunteer');
        $orgId    = $this->createOrganization($ownerId, 'approved');

        // Create opportunity via service
        $opportunity = VolunteerService::createOpportunity($ownerId, [
            'organization_id' => $orgId,
            'title'           => 'Integration Test Opportunity',
            'description'     => 'Test opportunity for lifecycle test',
            'location'        => 'Remote',
        ]);
        $this->assertNotNull($opportunity->id, 'createOpportunity should succeed');

        // Apply (signature is apply(opportunityId, userId) and returns the VolApplication)
        $application = VolunteerService::apply((int) $opportunity->id, $userId);
        $appId = (int) $application->id;
        $this->assertGreaterThan(0, $appId, 'apply should succeed');

        // Approve application
        $approved = VolunteerService::handleApplication($appId, $ownerId, 'approve');
        $this->assertTrue($approved, 'handleApplication approve should succeed');

        // Log hours
        $logId = VolunteerService::logHours($userId, [
            'organization_id' => $orgId,
            'date'            => date('Y-m-d', strtotime('-1 day')),
            'hours'           => 3,
            'description'     => 'Integration test hours',
        ]);
        $this->assertNotNull($logId, 'logHours should succeed');

        // Get summary
        $summary = VolunteerService::getHoursSummary($userId);
        $this->assertIsArray($summary);
        $this->assertArrayHasKey('total_verified', $summary);
        $this->assertArrayHasKey('total_pending', $summary);
        // At least some hours should be recorded (pending or verified)
        $totalRecorded = ((float)$summary['total_verified']) + ((float)$summary['total_pending']);
        $this->assertGreaterThan(0, $totalRecorded);
    }

    // ==========================================
    // Waitlist reorder: 3 users join, middle user leaves, last user moves up
    // ==========================================

    public function testWaitlistFlowJoinLeaveReorder(): void
    {
        $this->requireTables(['vol_shift_waitlist']);

        $ownerId = $this->createUser('wl-flow-owner');
        $user1   = $this->createUser('wl-flow-user1');
        $user2   = $this->createUser('wl-flow-user2');
        $user3   = $this->createUser('wl-flow-user3');
        [, $shiftId] = $this->createOpportunityAndShift($ownerId);

        ShiftWaitlistService::join($shiftId, $user1);
        ShiftWaitlistService::join($shiftId, $user2);
        ShiftWaitlistService::join($shiftId, $user3);

        // Verify initial positions
        $pos1 = ShiftWaitlistService::getUserPosition($shiftId, $user1);
        $pos2 = ShiftWaitlistService::getUserPosition($shiftId, $user2);
        $pos3 = ShiftWaitlistService::getUserPosition($shiftId, $user3);
        $this->assertSame(1, $pos1['position']);
        $this->assertSame(2, $pos2['position']);
        $this->assertSame(3, $pos3['position']);

        // User 2 leaves
        $left = ShiftWaitlistService::leave($shiftId, $user2);
        $this->assertTrue($left);

        // User 3 should now be at position 2
        $pos3After = ShiftWaitlistService::getUserPosition($shiftId, $user3);
        $this->assertNotNull($pos3After);
        $this->assertSame(2, $pos3After['position']);

        // User 1 still at position 1
        $pos1After = ShiftWaitlistService::getUserPosition($shiftId, $user1);
        $this->assertSame(1, $pos1After['position']);
    }

    // ==========================================
    // Swap flow: request and cancel
    // ==========================================

    public function testSwapFlowRequestAndCancel(): void
    {
        $this->requireTables(['vol_shift_swap_requests']);

        $ownerId    = $this->createUser('swap-flow-owner');
        $userA      = $this->createUser('swap-flow-userA');
        $userB      = $this->createUser('swap-flow-userB');
        [$opportunityId, $shiftA] = $this->createOpportunityAndShift($ownerId);

        // Create a second shift
        $this->query(
            'INSERT INTO vol_shifts (tenant_id, opportunity_id, start_time, end_time, capacity, created_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 5 DAY), DATE_ADD(DATE_ADD(NOW(), INTERVAL 5 DAY), INTERVAL 2 HOUR), 5, NOW())',
            [self::TENANT_ID, $opportunityId]
        );
        $shiftB = (int)DB::getPdo()->lastInsertId();

        // Approve both users
        $this->query(
            "INSERT INTO vol_applications (tenant_id, opportunity_id, user_id, shift_id, status, created_at) VALUES (?, ?, ?, ?, 'approved', NOW())",
            [self::TENANT_ID, $opportunityId, $userA, $shiftA]
        );
        $this->query(
            "INSERT INTO vol_applications (tenant_id, opportunity_id, user_id, shift_id, status, created_at) VALUES (?, ?, ?, ?, 'approved', NOW())",
            [self::TENANT_ID, $opportunityId, $userB, $shiftB]
        );

        // User A requests swap
        $swapId = ShiftSwapService::requestSwap($userA, [
            'from_shift_id' => $shiftA,
            'to_shift_id'   => $shiftB,
            'to_user_id'    => $userB,
        ]);
        $this->assertNotNull($swapId, 'requestSwap should succeed');

        // User A cancels the swap
        $cancelled = ShiftSwapService::cancel($swapId, $userA, self::TENANT_ID);
        $this->assertTrue($cancelled);

        // Assert swap status is cancelled
        $status = (string)$this->query(
            'SELECT status FROM vol_shift_swap_requests WHERE id = ? AND tenant_id = ?',
            [$swapId, self::TENANT_ID]
        )->fetchColumn();
        $this->assertSame('cancelled', $status);
    }

    // ==========================================
    // Check-in flow: generate token, set shift in window, verify, check out
    // ==========================================

    public function testCheckInFlowGenerateAndVerify(): void
    {
        $this->requireTables(['vol_shift_checkins']);

        $ownerId = $this->createUser('checkin-flow-owner');
        $userId  = $this->createUser('checkin-flow-user');
        [$opportunityId, $shiftId] = $this->createOpportunityAndShift($ownerId);

        // Approve the user for the shift
        $this->query(
            "INSERT INTO vol_applications (tenant_id, opportunity_id, user_id, shift_id, status, created_at) VALUES (?, ?, ?, ?, 'approved', NOW())",
            [self::TENANT_ID, $opportunityId, $userId, $shiftId]
        );

        // Generate check-in token
        $token = VolunteerCheckInService::generateToken($shiftId, $userId);
        $this->assertNotNull($token, 'generateToken should succeed for approved user');
        $this->assertNotEmpty($token);

        // Move shift into the 30-minute check-in window
        $this->query(
            'UPDATE vol_shifts SET start_time = DATE_ADD(NOW(), INTERVAL 10 MINUTE), end_time = DATE_ADD(NOW(), INTERVAL 2 HOUR) WHERE id = ?',
            [$shiftId]
        );

        // Verify check-in
        $checkIn = (new VolunteerCheckInService())->verifyCheckIn($token);
        $this->assertNotNull($checkIn, 'verifyCheckIn should succeed within window');
        $this->assertSame('checked_in', $checkIn['status']);

        // Check out
        $checkedOut = (new VolunteerCheckInService())->checkOut($token);
        $this->assertTrue($checkedOut, 'checkOut should succeed');

        // Verify DB status
        $dbStatus = (string)$this->query(
            'SELECT status FROM vol_shift_checkins WHERE qr_token = ? AND tenant_id = ?',
            [$token, self::TENANT_ID]
        )->fetchColumn();
        $this->assertSame('checked_out', $dbStatus);
    }

    // ==========================================
    // Helpers
    // ==========================================

    private function createUser(string $prefix): int
    {
        $uniq = $prefix . '-' . str_replace('.', '', (string)microtime(true)) . '-' . random_int(1000, 9999);
        $this->query(
            'INSERT INTO users (tenant_id, email, username, first_name, last_name, name, balance, is_approved, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())',
            [self::TENANT_ID, $uniq . '@example.test', $uniq, 'Test', 'User', 'Test User', 0]
        );
        return (int)DB::getPdo()->lastInsertId();
    }

    private function createOrganization(int $ownerId, string $status = 'approved'): int
    {
        $uniq = 'org-' . str_replace('.', '', (string)microtime(true)) . '-' . random_int(1000, 9999);
        $this->query(
            'INSERT INTO vol_organizations (tenant_id, user_id, name, description, contact_email, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())',
            [self::TENANT_ID, $ownerId, $uniq, 'Test organization description', $uniq . '@example.test', $status]
        );
        return (int)DB::getPdo()->lastInsertId();
    }

    /** @return array{0:int,1:int} [opportunityId, shiftId] */
    private function createOpportunityAndShift(int $ownerId): array
    {
        $orgId = $this->createOrganization($ownerId, 'approved');
        $uniq  = 'opp-' . str_replace('.', '', (string)microtime(true)) . '-' . random_int(1000, 9999);
        $this->query(
            "INSERT INTO vol_opportunities (tenant_id, organization_id, created_by, title, description, location, status, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, 'open', 1, NOW())",
            [self::TENANT_ID, $orgId, $ownerId, $uniq, 'Test opportunity', 'Remote']
        );
        $opportunityId = (int)DB::getPdo()->lastInsertId();
        $this->query(
            'INSERT INTO vol_shifts (tenant_id, opportunity_id, start_time, end_time, capacity, created_at) VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 3 DAY), DATE_ADD(DATE_ADD(NOW(), INTERVAL 3 DAY), INTERVAL 2 HOUR), 5, NOW())',
            [self::TENANT_ID, $opportunityId]
        );
        $shiftId = (int)DB::getPdo()->lastInsertId();
        return [$opportunityId, $shiftId];
    }

    /** @param string[] $tables */
    private function requireTables(array $tables): void
    {
        foreach ($tables as $table) {
            $exists = (int)$this->query(
                'SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
                [$table]
            )->fetchColumn();
            if ($exists === 0) {
                $this->markTestSkipped('Required table not present in test DB: ' . $table);
            }
        }
    }

    /**
     * Run a raw prepared statement on the test connection (replaces the removed
     * legacy App\Core\Database::query() helper).
     */
    private function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = DB::getPdo()->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }
}
