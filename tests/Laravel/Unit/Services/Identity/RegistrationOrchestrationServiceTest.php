<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services\Identity;

use Tests\Laravel\TestCase;
use App\Services\Identity\RegistrationOrchestrationService;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

class RegistrationOrchestrationServiceTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Store a registration policy for the test tenant (replacing any existing
     * row; rolled back after the test) and return a fresh unapproved user id.
     */
    private function usePolicy(string $mode, array $overrides = []): int
    {
        DB::table('tenant_registration_policies')->where('tenant_id', $this->testTenantId)->delete();
        DB::table('tenant_registration_policies')->insert(array_merge([
            'tenant_id' => $this->testTenantId,
            'registration_mode' => $mode,
            'verification_provider' => null,
            'verification_level' => 'none',
            'post_verification' => 'activate',
            'fallback_mode' => 'none',
            'require_email_verify' => 0,
            'provider_config' => null,
            'is_active' => 1,
        ], $overrides));

        return (int) User::factory()->forTenant($this->testTenantId)->create([
            'is_approved' => false,
            'status' => 'pending',
        ])->id;
    }

    public function test_process_registration_returns_array_with_required_keys_for_open_mode(): void
    {
        $userId = $this->usePolicy('open');

        $result = RegistrationOrchestrationService::processRegistration($userId, $this->testTenantId);

        $this->assertArrayHasKey('action', $result);
        $this->assertArrayHasKey('requires_verification', $result);
        $this->assertArrayHasKey('requires_approval', $result);
        $this->assertArrayHasKey('next_steps', $result);
        $this->assertArrayHasKey('message', $result);
    }

    public function test_process_registration_open_mode_returns_activated_action(): void
    {
        $userId = $this->usePolicy('open');

        $result = RegistrationOrchestrationService::processRegistration($userId, $this->testTenantId);

        $this->assertSame('activated', $result['action']);
        $this->assertFalse($result['requires_verification']);
        $this->assertFalse($result['requires_approval']);
        $this->assertIsArray($result['next_steps']);
        $this->assertIsString($result['message']);
    }

    public function test_process_registration_invite_only_requires_approval(): void
    {
        $userId = $this->usePolicy('invite_only');

        $result = RegistrationOrchestrationService::processRegistration($userId, $this->testTenantId);

        $this->assertSame('pending_approval', $result['action']);
        $this->assertTrue($result['requires_approval']);
    }

    public function test_process_registration_open_with_approval_requires_approval(): void
    {
        $userId = $this->usePolicy('open_with_approval');

        $result = RegistrationOrchestrationService::processRegistration($userId, $this->testTenantId);

        $this->assertSame('pending_approval', $result['action']);
        $this->assertFalse($result['requires_verification']);
        $this->assertTrue($result['requires_approval']);
    }

    public function test_process_registration_verified_identity_no_provider_falls_back_to_approval(): void
    {
        $userId = $this->usePolicy('verified_identity', [
            'verification_level' => 'document_selfie',
            'verification_provider' => null, // No provider configured
        ]);

        $result = RegistrationOrchestrationService::processRegistration($userId, $this->testTenantId);

        // With no provider and no fallback, it falls through to handleOpenWithApproval
        $this->assertSame('pending_approval', $result['action']);
    }

    public function test_admin_review_throws_for_invalid_decision(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Decision must be "approve" or "reject".');

        RegistrationOrchestrationService::adminReview(1, 99, 'maybe');
    }

    public function test_admin_review_throws_when_session_not_found(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Verification session not found.');

        RegistrationOrchestrationService::adminReview(PHP_INT_MAX, 1, 'approve');
    }

    public function test_trigger_fallback_admin_review_returns_pending_approval(): void
    {
        $userId = $this->usePolicy('verified_identity', [
            'verification_level' => 'document_selfie',
            'verification_provider' => 'stripe_identity',
            'fallback_mode' => 'admin_review',
        ]);

        $result = RegistrationOrchestrationService::triggerFallback($userId, $this->testTenantId, 'provider_unavailable');

        $this->assertSame('pending_approval', $result['action']);
        $this->assertTrue($result['requires_approval']);
        $this->assertFalse($result['requires_verification']);
    }

    public function test_get_registration_status_returns_not_found_for_unknown_user(): void
    {
        $result = RegistrationOrchestrationService::getRegistrationStatus(PHP_INT_MAX, $this->testTenantId);

        $this->assertSame('not_found', $result['status']);
    }
}
