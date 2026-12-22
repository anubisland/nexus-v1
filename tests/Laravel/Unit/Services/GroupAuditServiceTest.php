<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace Tests\Laravel\Unit\Services;

use Tests\Laravel\TestCase;
use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use App\Core\TenantContext;
use App\Services\GroupAuditService;

/**
 * GroupAuditService Tests
 *
 * Tests comprehensive audit logging for group actions,
 * including creation, updates, member management, and content moderation.
 */
class GroupAuditServiceTest extends \Tests\Laravel\TestCase
{
    use DatabaseTransactions;

    protected static ?int $staticTenantId = 2;
    protected static ?int $testUserId = null;
    protected static ?int $testGroupId = null;

    protected function setUp(): void
    {
        parent::setUp();
        TenantContext::setById(self::$staticTenantId);

        // Fresh fixtures per test, rolled back by DatabaseTransactions
        $user = User::factory()->forTenant(self::$staticTenantId)->create();
        self::$testUserId = (int) $user->id;
        self::$testGroupId = (int) Group::factory()->forTenant(self::$staticTenantId)->create([
            'owner_id' => $user->id,
        ])->id;
    }

    /** Run a raw prepared statement on the test connection (inside the transaction). */
    private function dbQuery(string $sql, array $params = []): \PDOStatement
    {
        $stmt = DB::getPdo()->prepare($sql);
        $stmt->setFetchMode(\PDO::FETCH_ASSOC);
        $stmt->execute($params);

        return $stmt;
    }

    // ==========================================
    // Action Constants Tests
    // ==========================================

    public function testGroupActionConstantsExist(): void
    {
        $this->assertEquals('group_created', GroupAuditService::ACTION_GROUP_CREATED);
        $this->assertEquals('group_updated', GroupAuditService::ACTION_GROUP_UPDATED);
        $this->assertEquals('group_deleted', GroupAuditService::ACTION_GROUP_DELETED);
        $this->assertEquals('group_featured', GroupAuditService::ACTION_GROUP_FEATURED);
    }

    public function testMemberActionConstantsExist(): void
    {
        $this->assertEquals('member_joined', GroupAuditService::ACTION_MEMBER_JOINED);
        $this->assertEquals('member_left', GroupAuditService::ACTION_MEMBER_LEFT);
        $this->assertEquals('member_kicked', GroupAuditService::ACTION_MEMBER_KICKED);
        $this->assertEquals('member_banned', GroupAuditService::ACTION_MEMBER_BANNED);
    }

    public function testContentActionConstantsExist(): void
    {
        $this->assertEquals('discussion_created', GroupAuditService::ACTION_DISCUSSION_CREATED);
        $this->assertEquals('post_created', GroupAuditService::ACTION_POST_CREATED);
        $this->assertEquals('post_moderated', GroupAuditService::ACTION_POST_MODERATED);
    }

    // ==========================================
    // Log Tests
    // ==========================================

    public function testLogCreatesAuditEntry(): void
    {
        $logId = GroupAuditService::log(
            GroupAuditService::ACTION_GROUP_UPDATED,
            self::$testGroupId,
            self::$testUserId,
            ['field' => 'name', 'old' => 'Old Name', 'new' => 'New Name']
        );

        $this->assertNotNull($logId);
        // log() returns the inserted id, which may be a numeric string
        $this->assertIsNumeric($logId);

        // Cleanup
        $this->dbQuery("DELETE FROM group_audit_log WHERE id = ?", [$logId]);
    }

    public function testLogIncludesDetails(): void
    {
        $details = ['action' => 'test', 'value' => 123];
        $logId = GroupAuditService::log(
            GroupAuditService::ACTION_GROUP_CREATED,
            self::$testGroupId,
            self::$testUserId,
            $details
        );

        // Verify details stored as JSON
        $stmt = $this->dbQuery("SELECT details FROM group_audit_log WHERE id = ?", [$logId]);
        $log = $stmt->fetch();
        $storedDetails = json_decode($log['details'], true);

        $this->assertEquals($details, $storedDetails);

        // Cleanup
        $this->dbQuery("DELETE FROM group_audit_log WHERE id = ?", [$logId]);
    }

    public function testLogCapturesIPAddress(): void
    {
        $logId = GroupAuditService::log(
            GroupAuditService::ACTION_GROUP_UPDATED,
            self::$testGroupId,
            self::$testUserId
        );

        $stmt = $this->dbQuery("SELECT ip_address FROM group_audit_log WHERE id = ?", [$logId]);
        $log = $stmt->fetch();

        $this->assertArrayHasKey('ip_address', $log);

        // Cleanup
        $this->dbQuery("DELETE FROM group_audit_log WHERE id = ?", [$logId]);
    }

    // ==========================================
    // Get Logs Tests
    // ==========================================

    public function testGetGroupLogReturnsArray(): void
    {
        $logs = GroupAuditService::getGroupLog(self::$testGroupId);
        $this->assertIsArray($logs);
    }

    public function testGetGroupLogFiltersByAction(): void
    {
        // Create test log
        $logId = GroupAuditService::log(
            GroupAuditService::ACTION_GROUP_UPDATED,
            self::$testGroupId,
            self::$testUserId
        );

        $logs = GroupAuditService::getGroupLog(
            self::$testGroupId,
            ['action' => GroupAuditService::ACTION_GROUP_UPDATED]
        );
        $this->assertIsArray($logs);

        foreach ($logs as $log) {
            $this->assertEquals(GroupAuditService::ACTION_GROUP_UPDATED, $log['action']);
        }

        // Cleanup
        $this->dbQuery("DELETE FROM group_audit_log WHERE id = ?", [$logId]);
    }

    // ==========================================
    // Get User Activity Tests
    // ==========================================

    public function testGetUserGroupActivityReturnsArray(): void
    {
        $logs = GroupAuditService::getUserGroupActivity(self::$testGroupId, self::$testUserId);
        $this->assertIsArray($logs);
    }

    // ==========================================
    // Statistics Tests
    // ==========================================

    public function testGetActivitySummaryReturnsArray(): void
    {
        $stats = GroupAuditService::getActivitySummary(self::$testGroupId);
        $this->assertIsArray($stats);
    }
}
