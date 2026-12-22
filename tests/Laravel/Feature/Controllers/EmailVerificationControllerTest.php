<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Feature\Controllers;

use Tests\Laravel\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Jobs\SendEmailVerificationJob;
use App\Models\User;
use Illuminate\Support\Facades\Bus;

/**
 * Feature tests for EmailVerificationController — email verification and resend.
 *
 * These are public endpoints (rate-limited) — no auth required.
 */
class EmailVerificationControllerTest extends TestCase
{
    use DatabaseTransactions;

    // ------------------------------------------------------------------
    //  POST /auth/verify-email (public, rate-limited)
    // ------------------------------------------------------------------

    public function test_verify_email_requires_token(): void
    {
        $response = $this->apiPost('/auth/verify-email', []);

        $this->assertContains($response->getStatusCode(), [400, 422]);
    }

    public function test_verify_email_rejects_invalid_token(): void
    {
        $response = $this->apiPost('/auth/verify-email', [
            'token' => 'invalid-token-abc123',
        ]);

        $this->assertContains($response->getStatusCode(), [400, 404, 422]);
    }

    // ------------------------------------------------------------------
    //  POST /auth/resend-verification (public, rate-limited)
    // ------------------------------------------------------------------

    public function test_resend_verification_requires_auth(): void
    {
        // The route is public but the controller resends for the authenticated user only.
        $response = $this->apiPost('/auth/resend-verification', []);

        $response->assertStatus(401);
    }

    // ------------------------------------------------------------------
    //  POST /auth/resend-verification-by-email (public, rate-limited)
    // ------------------------------------------------------------------

    public function test_resend_verification_by_email_returns_generic_response_without_email(): void
    {
        // Anti-enumeration: a missing/invalid email gets the same generic 200 response.
        $response = $this->apiPost('/auth/resend-verification-by-email', []);

        $response->assertStatus(200);
        $response->assertJsonStructure(['data' => ['message']]);
    }

    private function resendByEmail(string $email): \Illuminate\Testing\TestResponse
    {
        return $this->apiPost('/auth/resend-verification-by-email', ['email' => $email]);
    }

    public function test_resend_by_email_unknown_email_gets_same_response_and_no_job(): void
    {
        Bus::fake();
        $known = User::factory()->forTenant($this->testTenantId)->create(['email_verified_at' => null]);

        $unknown = $this->resendByEmail('nobody-' . uniqid() . '@example.com');
        $existing = $this->resendByEmail($known->email);

        $unknown->assertStatus(200);
        $existing->assertStatus(200);
        $this->assertSame($existing->json(), $unknown->json());
        Bus::assertDispatchedTimes(SendEmailVerificationJob::class, 1);
    }

    public function test_resend_by_email_dispatches_job_for_unverified_user(): void
    {
        Bus::fake();
        $user = User::factory()->forTenant($this->testTenantId)->create(['email_verified_at' => null]);

        $this->resendByEmail($user->email)->assertStatus(200);

        Bus::assertDispatched(SendEmailVerificationJob::class, fn ($job) =>
            $job->userId === $user->id && $job->tenantId === $this->testTenantId);
    }

    public function test_resend_by_email_skips_verified_user(): void
    {
        Bus::fake();
        $user = User::factory()->forTenant($this->testTenantId)->create(['email_verified_at' => now()]);

        $this->resendByEmail($user->email)->assertStatus(200);

        Bus::assertNotDispatched(SendEmailVerificationJob::class);
    }

    public function test_resend_by_email_cooldown_returns_same_response_without_second_job(): void
    {
        Bus::fake();
        $user = User::factory()->forTenant($this->testTenantId)->create(['email_verified_at' => null]);

        $first = $this->resendByEmail($user->email);
        $second = $this->resendByEmail(strtoupper($user->email));

        $second->assertStatus(200);
        $this->assertSame($first->json(), $second->json());
        Bus::assertDispatchedTimes(SendEmailVerificationJob::class, 1);
    }
}
