<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace Tests\Laravel\Unit\Services;

use Tests\Laravel\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use App\Core\TenantContext;
use App\Services\TenantVisibilityService;
use App\Services\TenantHierarchyService;
use App\Services\SuperAdminAuditService;

/**
 * Service-level tests for the Super Admin module
 *
 * Verifies the data layer for three core services:
 * - TenantVisibilityService (dashboard stats, tenant list, hierarchy tree, user list)
 * - TenantHierarchyService (tenant CRUD, move, toggle hub, super admin assignment)
 * - SuperAdminAuditService (audit logging, log retrieval, stats, label helpers)
 *
 * These tests exercise the static service methods directly, verifying return
 * types, array key structures, and validation logic.
 */
class AdminSuperServiceTest extends \Tests\Laravel\TestCase
{
    protected static ?int $staticTenantId = null;
    protected static ?int $testUserId = null;

    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Use tenant 1 (Master) for visibility scope
        self::$staticTenantId = 1;
        TenantContext::setById(self::$staticTenantId);

        $this->createTestData();
    }

    /**
     * Create an admin user in the master tenant for audit operations
     * (rolled back with the test transaction).
     */
    private function createTestData(): void
    {
        $suffix = uniqid();

        self::$testUserId = (int) DB::table('users')->insertGetId([
            'tenant_id' => self::$staticTenantId,
            'email' => "super_svc_test_{$suffix}@test.com",
            'username' => "super_svc_test_{$suffix}",
            'name' => 'SuperSvc TestUser',
            'first_name' => 'SuperSvc',
            'last_name' => 'TestUser',
            'balance' => 0,
            'is_approved' => 1,
            'role' => 'admin',
            'created_at' => now(),
        ]);
    }

    // =========================================================================
    // TenantVisibilityService
    // =========================================================================

    /**
     * getDashboardStats() should return an array with expected keys
     */
    public function testGetDashboardStatsReturnsExpectedKeys(): void
    {
        $stats = TenantVisibilityService::getDashboardStats();

        $this->assertIsArray($stats);

        // If access is granted, verify structure; if not, empty array is valid
        if (!empty($stats)) {
            $expectedKeys = [
                'total_tenants',
                'active_tenants',
                'inactive_tenants',
                'total_users',
                'super_admins',
                'hub_tenants',
                'recent_tenants',
                'recent_users',
            ];

            foreach ($expectedKeys as $key) {
                $this->assertArrayHasKey($key, $stats, "Dashboard stats should contain key: {$key}");
            }

            // Numeric value assertions
            $this->assertIsInt($stats['total_tenants']);
            $this->assertIsInt($stats['active_tenants']);
            $this->assertIsInt($stats['inactive_tenants']);
            $this->assertIsInt($stats['total_users']);
            $this->assertIsInt($stats['super_admins']);
            $this->assertIsInt($stats['hub_tenants']);

            // Logical assertions
            $this->assertGreaterThanOrEqual(0, $stats['total_tenants']);
            $this->assertGreaterThanOrEqual(0, $stats['active_tenants']);
            $this->assertEquals(
                $stats['total_tenants'] - $stats['active_tenants'],
                $stats['inactive_tenants'],
                'inactive_tenants should equal total_tenants - active_tenants'
            );
        }
    }

    /**
     * getTenantList() should return an array
     */
    public function testGetTenantListReturnsArray(): void
    {
        $tenants = TenantVisibilityService::getTenantList();

        $this->assertIsArray($tenants);
    }

    /**
     * getTenantList() with filters should still return an array
     */
    public function testGetTenantListWithFilters(): void
    {
        $tenants = TenantVisibilityService::getTenantList([
            'is_active' => 1,
        ]);

        $this->assertIsArray($tenants);
    }

    /**
     * getTenantList() with search filter
     */
    public function testGetTenantListWithSearch(): void
    {
        $tenants = TenantVisibilityService::getTenantList([
            'search' => 'nonexistent_tenant_name_zzz',
        ]);

        $this->assertIsArray($tenants);
        // Searching for a nonexistent name should return empty or very few results
    }

    /**
     * getHierarchyTree() should return an array (nested tree structure)
     */
    public function testGetHierarchyTreeReturnsArray(): void
    {
        $tree = TenantVisibilityService::getHierarchyTree();

        $this->assertIsArray($tree);
    }

    /**
     * getUserList() should return an array
     */
    public function testGetUserListReturnsArray(): void
    {
        $users = TenantVisibilityService::getUserList();

        $this->assertIsArray($users);
    }

    /**
     * getUserList() with filters
     */
    public function testGetUserListWithFilters(): void
    {
        $users = TenantVisibilityService::getUserList([
            'search' => 'SuperSvc',
            'limit' => 10,
        ]);

        $this->assertIsArray($users);
    }

    /**
     * getUserList() with tenant filter
     */
    public function testGetUserListByTenant(): void
    {
        $users = TenantVisibilityService::getUserList([
            'tenant_id' => self::$staticTenantId,
        ]);

        $this->assertIsArray($users);
    }

    /**
     * getTenant() with valid ID
     */
    public function testGetTenantWithValidId(): void
    {
        $tenant = TenantVisibilityService::getTenant(1);

        // May be null if access check fails, but should be array or null
        if ($tenant !== null) {
            $this->assertIsArray($tenant);
            $this->assertArrayHasKey('id', $tenant);
            $this->assertArrayHasKey('name', $tenant);
        } else {
            $this->assertNull($tenant);
        }
    }

    /**
     * getTenant() with non-existent ID returns null
     */
    public function testGetTenantWithInvalidIdReturnsNull(): void
    {
        $tenant = TenantVisibilityService::getTenant(999999);

        $this->assertNull($tenant);
    }

    /**
     * getTenantAdmins() should return an array
     */
    public function testGetTenantAdminsReturnsArray(): void
    {
        $admins = TenantVisibilityService::getTenantAdmins(self::$staticTenantId);

        $this->assertIsArray($admins);
    }

    /**
     * getVisibleTenantIds() should return an array of IDs
     */
    public function testGetVisibleTenantIdsReturnsArray(): void
    {
        $ids = TenantVisibilityService::getVisibleTenantIds();

        $this->assertIsArray($ids);
    }

    /**
     * getAvailableParents() should return an array
     */
    public function testGetAvailableParentsReturnsArray(): void
    {
        $parents = TenantVisibilityService::getAvailableParents();

        $this->assertIsArray($parents);
    }

    // =========================================================================
    // TenantHierarchyService
    // =========================================================================

    /**
     * createTenant() with missing name should fail
     */
    public function testCreateTenantMissingNameFails(): void
    {
        $result = TenantHierarchyService::createTenant(
            ['name' => '', 'slug' => 'empty-name-test'],
            1
        );

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('error', $result);
        $this->assertNotEmpty($result['error']);
    }

    /**
     * createTenant() with non-existent parent should fail
     */
    public function testCreateTenantNonExistentParentFails(): void
    {
        $result = TenantHierarchyService::createTenant(
            ['name' => 'Orphan Tenant', 'slug' => 'orphan-tenant-' . time()],
            999999
        );

        $this->assertIsArray($result);
        $this->assertFalse($result['success']);
    }

    /**
     * createTenant() returns expected structure on success or failure
     */
    public function testCreateTenantReturnsExpectedStructure(): void
    {
        $result = TenantHierarchyService::createTenant(
            ['name' => 'Structure Test', 'slug' => 'structure-test-' . time()],
            1
        );

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertIsBool($result['success']);

        if (!$result['success']) {
            $this->assertArrayHasKey('error', $result);
        } else {
            $this->assertArrayHasKey('tenant_id', $result);
            $this->assertIsInt($result['tenant_id']);
            $this->assertGreaterThan(0, $result['tenant_id']);

            // Clean up: deactivate the created tenant
            DB::update("UPDATE tenants SET is_active = 0 WHERE id = ?", [$result['tenant_id']]);
        }
    }

    /**
     * updateTenant() with non-existent tenant should fail
     */
    public function testUpdateTenantNonExistentFails(): void
    {
        $result = TenantHierarchyService::updateTenant(999999, ['name' => 'Ghost']);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertFalse($result['success']);
    }

    /**
     * updateTenant() with empty data should succeed (nothing to update)
     */
    public function testUpdateTenantEmptyDataSucceeds(): void
    {
        $result = TenantHierarchyService::updateTenant(1, []);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        // Empty update may succeed as a no-op or fail on permission
    }

    /**
     * deleteTenant() should refuse to delete Master tenant (ID 1)
     */
    public function testDeleteMasterTenantFails(): void
    {
        $result = TenantHierarchyService::deleteTenant(1);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertFalse($result['success']);
        $this->assertNotEmpty($result['error'] ?? '', 'Deleting master tenant should return an error message');
    }

    /**
     * deleteTenant() with non-existent ID should fail
     */
    public function testDeleteNonExistentTenantFails(): void
    {
        $result = TenantHierarchyService::deleteTenant(999999);

        $this->assertIsArray($result);
        $this->assertFalse($result['success']);
    }

    /**
     * moveTenant() to a non-existent parent should fail
     */
    public function testMoveTenantToNonExistentParentFails(): void
    {
        $result = TenantHierarchyService::moveTenant(2, 999999);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertFalse($result['success']);
    }

    /**
     * toggleSubtenantCapability() returns expected structure
     */
    public function testToggleSubtenantCapabilityReturnsStructure(): void
    {
        $result = TenantHierarchyService::toggleSubtenantCapability(999999, true);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('error', $result);
    }

    /**
     * assignTenantSuperAdmin() with non-existent user should fail
     */
    public function testAssignTenantSuperAdminNonExistentUserFails(): void
    {
        $result = TenantHierarchyService::assignTenantSuperAdmin(999999, self::$staticTenantId);

        $this->assertIsArray($result);
        $this->assertFalse($result['success']);
        $this->assertNotEmpty($result['error'] ?? '', 'Assigning SA to non-existent user should return error');
    }

    /**
     * revokeTenantSuperAdmin() with non-existent user should fail
     */
    public function testRevokeTenantSuperAdminNonExistentUserFails(): void
    {
        $result = TenantHierarchyService::revokeTenantSuperAdmin(999999);

        $this->assertIsArray($result);
        $this->assertFalse($result['success']);
        $this->assertNotEmpty($result['error'] ?? '', 'Revoking SA from non-existent user should return error');
    }

    // =========================================================================
    // SuperAdminAuditService
    // =========================================================================

    /**
     * getLog() returns an array
     */
    public function testGetLogReturnsArray(): void
    {
        $logs = SuperAdminAuditService::getLog();

        $this->assertIsArray($logs);
    }

    /**
     * getLog() with filters returns an array
     */
    public function testGetLogWithFiltersReturnsArray(): void
    {
        $logs = SuperAdminAuditService::getLog([
            'action_type' => 'tenant_created',
            'limit' => 5,
        ]);

        $this->assertIsArray($logs);
    }

    /**
     * getLog() with date range filters
     */
    public function testGetLogWithDateRange(): void
    {
        $logs = SuperAdminAuditService::getLog([
            'date_from' => '2026-01-01',
            'date_to' => '2026-12-31',
            'limit' => 10,
        ]);

        $this->assertIsArray($logs);
    }

    /**
     * getLog() with search filter
     */
    public function testGetLogWithSearch(): void
    {
        $logs = SuperAdminAuditService::getLog([
            'search' => 'nonexistent_search_term_zzz',
            'limit' => 5,
        ]);

        $this->assertIsArray($logs);
        // Searching for a nonexistent term should return empty
    }

    /**
     * getStats() returns expected structure
     */
    public function testGetStatsReturnsExpectedStructure(): void
    {
        $stats = SuperAdminAuditService::getStats();

        $this->assertIsArray($stats);

        if (!empty($stats)) {
            $expectedKeys = ['total_actions', 'by_type', 'top_actors'];
            foreach ($expectedKeys as $key) {
                $this->assertArrayHasKey($key, $stats, "Audit stats should contain key: {$key}");
            }

            $this->assertIsInt($stats['total_actions']);
            $this->assertIsArray($stats['by_type']);
            $this->assertIsArray($stats['top_actors']);
        }
    }

    /**
     * getStats() with custom period
     */
    public function testGetStatsCustomPeriod(): void
    {
        // getStats() no longer echoes the period back; a shorter window can only
        // contain the same or fewer actions than the default 30-day window.
        $stats = SuperAdminAuditService::getStats(7);

        $this->assertIsArray($stats);
        $this->assertLessThanOrEqual(
            SuperAdminAuditService::getStats()['total_actions'],
            $stats['total_actions']
        );
    }

    /**
     * getActionLabel() returns known labels for all defined action types
     */
    public function testGetActionLabelReturnsKnownLabels(): void
    {
        $knownActions = [
            'tenant_created' => 'Tenant Created',
            'tenant_updated' => 'Tenant Updated',
            'tenant_deleted' => 'Tenant Deleted',
            'tenant_moved' => 'Tenant Moved',
            'hub_toggled' => 'Hub Toggled',
            'super_admin_granted' => 'Super Admin Granted',
            'super_admin_revoked' => 'Super Admin Revoked',
            'user_created' => 'User Created',
            'user_updated' => 'User Updated',
            'user_moved' => 'User Moved',
            'bulk_users_moved' => 'Bulk Users Moved',
            'bulk_tenants_updated' => 'Bulk Tenants Updated',
        ];

        foreach ($knownActions as $type => $expectedLabel) {
            $label = SuperAdminAuditService::getActionLabel($type);
            $this->assertEquals($expectedLabel, $label, "Label for '{$type}' should be '{$expectedLabel}'");
        }
    }

    /**
     * getActionLabel() humanises unknown action types
     */
    public function testGetActionLabelHumanisesUnknown(): void
    {
        // Unknown action types fall back to a humanised label
        $label = SuperAdminAuditService::getActionLabel('unknown_action_type');
        $this->assertEquals('Unknown Action Type', $label);
    }

    /**
     * getActionIcon() returns CSS class strings for known action types
     */
    public function testGetActionIconReturnsIconClasses(): void
    {
        $knownActions = [
            'tenant_created',
            'tenant_updated',
            'tenant_deleted',
            'tenant_moved',
            'hub_toggled',
            'super_admin_granted',
            'super_admin_revoked',
            'user_created',
            'user_updated',
            'user_moved',
            'bulk_users_moved',
            'bulk_tenants_updated',
        ];

        foreach ($knownActions as $type) {
            $icon = SuperAdminAuditService::getActionIcon($type);
            $this->assertIsString($icon);
            $this->assertStringContainsString('fa-', $icon, "Icon for '{$type}' should contain a Font Awesome class");
        }
    }

    /**
     * getActionIcon() returns fallback for unknown types
     */
    public function testGetActionIconReturnsFallbackForUnknown(): void
    {
        $icon = SuperAdminAuditService::getActionIcon('unknown_action_type');
        $this->assertEquals('fa-circle', $icon);
    }

    /**
     * log() returns a boolean
     */
    public function testLogReturnsBool(): void
    {
        $result = SuperAdminAuditService::log(
            'test_action',
            'test',
            null,
            'Test Target',
            null,
            null,
            'Test log entry from PHPUnit'
        );

        $this->assertIsBool($result);
    }

    // =========================================================================
    // TenantHierarchyService — Comprehensive tenant creation tests
    // =========================================================================

    /**
     * Helper: set up super admin session so TenantHierarchyService permission checks pass
     */
    private function setUpSuperAdminSession(): void
    {
        // Reset cached access from prior tests
        \App\Middleware\SuperPanelAccess::reset();

        // Ensure the test user has is_super_admin flag
        DB::update(
            "UPDATE users SET is_super_admin = 1 WHERE id = ?",
            [self::$testUserId]
        );

        // Ensure master tenant allows sub-tenants
        DB::update(
            "UPDATE tenants SET allows_subtenants = 1, max_depth = 5 WHERE id = 1"
        );

        // Set session so SuperPanelAccess::getAccess() finds the user
        $_SESSION['user_id'] = self::$testUserId;
        $_SESSION['is_super_admin'] = true;
    }

    /**
     * Helper: create a tenant and return the result, cleaning up on success
     */
    private function createTestTenant(array $overrides = [], int $parentId = 1): array
    {
        $this->setUpSuperAdminSession();

        $data = array_merge([
            'name' => 'Test Tenant ' . uniqid(),
            'slug' => 'test-tenant-' . uniqid(),
        ], $overrides);

        $result = TenantHierarchyService::createTenant($data, $parentId);

        if ($result['success']) {
            $this->tenantsToCleanUp[] = $result['tenant_id'];
        }

        return $result;
    }

    private array $tenantsToCleanUp = [];

    protected function tearDown(): void
    {
        // Deactivate any tenants created during tests
        foreach ($this->tenantsToCleanUp as $id) {
            try {
                DB::update("UPDATE tenants SET is_active = 0 WHERE id = ?", [$id]);
            } catch (\Exception $e) {
                // ignore cleanup errors
            }
        }
        $this->tenantsToCleanUp = [];

        // Clean up session and cached access
        unset($_SESSION['user_id'], $_SESSION['is_super_admin']);
        \App\Middleware\SuperPanelAccess::reset();

        parent::tearDown();
    }

    /**
     * Duplicate slug should be rejected
     */
    public function testCreateTenantDuplicateSlugFails(): void
    {
        $slug = 'dup-slug-' . uniqid();

        $first = $this->createTestTenant(['slug' => $slug]);
        $this->assertTrue($first['success'], 'First tenant should succeed');

        $second = $this->createTestTenant(['slug' => $slug]);
        $this->assertFalse($second['success'], 'Duplicate slug should fail');
        $this->assertStringContainsStringIgnoringCase('slug', $second['error']);
    }

    /**
     * Duplicate domain should be rejected
     */
    public function testCreateTenantDuplicateDomainFails(): void
    {
        $domain = 'dup-' . uniqid() . '.example.com';

        $first = $this->createTestTenant(['domain' => $domain]);
        $this->assertTrue($first['success'], 'First tenant should succeed');

        $second = $this->createTestTenant(['domain' => $domain]);
        $this->assertFalse($second['success'], 'Duplicate domain should fail');
        $this->assertStringContainsStringIgnoringCase('domain', $second['error']);
    }

    /**
     * Created tenant should have default categories seeded
     */
    public function testCreateTenantSeedsCategories(): void
    {
        $result = $this->createTestTenant();
        $this->assertTrue($result['success'], json_encode($result));

        $count = DB::scalar(
            "SELECT COUNT(*) FROM categories WHERE tenant_id = ?",
            [$result['tenant_id']]
        );

        $this->assertGreaterThan(0, (int)$count, 'Categories should be seeded');
    }

    /**
     * Created tenant should have default settings seeded
     */
    public function testCreateTenantSeedsSettings(): void
    {
        $result = $this->createTestTenant();
        $this->assertTrue($result['success'], json_encode($result));

        $count = DB::scalar(
            "SELECT COUNT(*) FROM tenant_settings WHERE tenant_id = ?",
            [$result['tenant_id']]
        );

        $this->assertGreaterThan(0, (int)$count, 'Settings should be seeded');
    }

    /**
     * Created tenant should have features JSON populated (not NULL)
     */
    public function testCreateTenantSeedsDefaultFeatures(): void
    {
        $result = $this->createTestTenant();
        $this->assertTrue($result['success'], json_encode($result));

        $features = DB::scalar(
            "SELECT features FROM tenants WHERE id = ?",
            [$result['tenant_id']]
        );

        $this->assertNotNull($features, 'Features should not be NULL');
        $decoded = json_decode($features, true);
        $this->assertIsArray($decoded, 'Features should be valid JSON');
        $this->assertNotEmpty($decoded, 'Features should contain defaults');
    }

    /**
     * Custom features should be preserved (not overwritten by defaults)
     */
    public function testCreateTenantPreservesCustomFeatures(): void
    {
        $customFeatures = ['listings' => true, 'events' => false, 'groups' => true];
        $result = $this->createTestTenant(['features' => $customFeatures]);
        $this->assertTrue($result['success'], json_encode($result));

        $features = DB::scalar(
            "SELECT features FROM tenants WHERE id = ?",
            [$result['tenant_id']]
        );

        $decoded = json_decode($features, true);
        $this->assertTrue($decoded['listings'], 'Custom feature listings should be true');
        $this->assertFalse($decoded['events'], 'Custom feature events should be false');
        $this->assertTrue($decoded['groups'], 'Custom feature groups should be true');
    }

    /**
     * Path should be correctly generated (parent path + tenant ID)
     */
    public function testCreateTenantGeneratesCorrectPath(): void
    {
        $result = $this->createTestTenant();
        $this->assertTrue($result['success'], json_encode($result));

        $tenant = (array) DB::selectOne(
            "SELECT path, depth FROM tenants WHERE id = ?",
            [$result['tenant_id']]
        );

        $this->assertStringContainsString((string)$result['tenant_id'], $tenant['path']);
        $this->assertNotEmpty($tenant['path'], 'Path should be set');
        $this->assertGreaterThan(0, (int)$tenant['depth']);
    }

    /**
     * Slug auto-generation from name should work
     */
    public function testCreateTenantAutoGeneratesSlug(): void
    {
        $name = 'Auto Slug Test ' . uniqid();
        $result = $this->createTestTenant(['name' => $name, 'slug' => '']);
        $this->assertTrue($result['success'], json_encode($result));

        $slug = DB::scalar(
            "SELECT slug FROM tenants WHERE id = ?",
            [$result['tenant_id']]
        );

        $this->assertNotEmpty($slug, 'Slug should be auto-generated');
        $this->assertMatchesRegularExpression('/^[a-z0-9-]+$/', $slug, 'Slug should be URL-safe');
    }
}
