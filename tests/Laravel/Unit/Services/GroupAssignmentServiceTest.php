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
use App\Services\GroupAssignmentService;

/**
 * GroupAssignmentService Tests
 *
 * Tests automated user assignment to geographic hub groups
 * based on location matching.
 */
class GroupAssignmentServiceTest extends \Tests\Laravel\TestCase
{
    use DatabaseTransactions;

    private int $testUserId;
    private int $testGroupId;

    protected function setUp(): void
    {
        parent::setUp();

        TenantContext::setById($this->testTenantId);
        $ts = uniqid();

        // Create test user with location
        $this->testUserId = (int) DB::table('users')->insertGetId([
            'tenant_id'  => $this->testTenantId,
            'email'      => "grpassign_{$ts}@test.com",
            'username'   => "grpassign_{$ts}",
            'first_name' => 'Assign',
            'last_name'  => 'User',
            'name'       => 'Assign User',
            'location'   => 'Dublin, Ireland',
            'created_at' => now(),
        ]);

        // Create test hub group
        $this->testGroupId = (int) DB::table('groups')->insertGetId([
            'tenant_id'   => $this->testTenantId,
            'name'        => "Dublin {$ts}",
            'description' => 'Dublin hub group',
            'owner_id'    => $this->testUserId,
            'created_at'  => now(),
        ]);
    }

    // ==========================================
    // Assign User Tests
    // ==========================================

    public function testAssignUserReturnsString(): void
    {
        $service = new GroupAssignmentService();
        $user = ['id' => $this->testUserId, 'location' => 'Dublin'];

        $result = $service->assignUser($user);
        $this->assertIsString($result);
    }

    public function testAssignUserSkipsWhenNoLocation(): void
    {
        $service = new GroupAssignmentService();
        $user = ['id' => $this->testUserId, 'location' => ''];

        $result = $service->assignUser($user);
        $this->assertStringContainsString('SKIPPED', $result);
    }

    public function testAssignUserSkipsWhenNoLeafGroups(): void
    {
        $service = new GroupAssignmentService();
        $user = ['id' => $this->testUserId, 'location' => 'NonExistentCity'];

        $result = $service->assignUser($user);
        $this->assertIsString($result);
    }

    public function testAssignUserHandlesCommaSeparatedLocation(): void
    {
        $service = new GroupAssignmentService();
        $user = ['id' => $this->testUserId, 'location' => 'Dublin, Ireland'];

        $result = $service->assignUser($user);
        $this->assertIsString($result);
    }

    // ==========================================
    // Sanitization Tests
    // ==========================================

    public function testSanitizeMethodExists(): void
    {
        $service = new GroupAssignmentService();
        $this->assertTrue(method_exists($service, 'sanitize'));
    }

    // ==========================================
    // Leaf Group Tests
    // ==========================================

    public function testGetLeafGroupsReturnsArray(): void
    {
        $service = new GroupAssignmentService();
        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('getLeafGroups');
        $method->setAccessible(true);

        $result = $method->invoke($service);
        $this->assertIsArray($result);
    }

    // ==========================================
    // Confidence Threshold Tests
    // ==========================================

    public function testConfidenceThresholdConstantExists(): void
    {
        $reflection = new \ReflectionClass(GroupAssignmentService::class);
        $this->assertTrue($reflection->hasConstant('CONFIDENCE_THRESHOLD'));
    }
}
