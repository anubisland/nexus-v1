<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Feature\Controllers;

use Tests\Laravel\TestCase;
use App\Http\Controllers\Api\OptionalIdentityVerificationController;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

/**
 * Feature tests for IdentityWebhookController — identity verification provider webhooks (public).
 */
class IdentityWebhookControllerTest extends TestCase
{
    use DatabaseTransactions;

    // ------------------------------------------------------------------
    //  POST /v2/webhooks/identity/{provider_slug} (PUBLIC — no auth)
    // ------------------------------------------------------------------

    public function test_webhook_is_public(): void
    {
        $response = $this->apiPost('/v2/webhooks/identity/onfido', [
            'event' => 'check.completed',
            'resource_id' => 'abc123',
        ]);

        // Should NOT return 401 — webhooks are public
        $this->assertNotEquals(401, $response->getStatusCode());
    }

    public function test_webhook_handles_unknown_provider(): void
    {
        $response = $this->apiPost('/v2/webhooks/identity/unknown-provider', [
            'event' => 'test',
        ]);

        $this->assertContains($response->getStatusCode(), [200, 400, 404, 422]);
    }

    /** @return array{0: string, 1: bool} the session status and whether the member got the badge */
    private function passedEventFor(?string $dateOfBirth): array
    {
        $member = User::factory()->forTenant($this->testTenantId)->create(['date_of_birth' => $dateOfBirth]);
        $sessionId = 'mock_' . uniqid();
        DB::table('identity_verification_sessions')->insert([
            'tenant_id' => $this->testTenantId, 'user_id' => $member->id, 'provider_slug' => 'mock',
            'provider_session_id' => $sessionId, 'verification_level' => 'document_only', 'status' => 'processing',
        ]);

        $this->apiPost('/v2/webhooks/identity/mock', ['session_id' => $sessionId, 'result' => 'passed'])->assertOk();

        return [
            DB::table('identity_verification_sessions')->where('provider_session_id', $sessionId)->value('status'),
            DB::table('member_verification_badges')->where('user_id', $member->id)->where('badge_type', 'id_verified')->exists(),
        ];
    }

    public function test_a_passed_check_verifies_only_members_who_are_18(): void
    {
        $this->assertSame(['passed', true], $this->passedEventFor('1990-05-01'));
        $this->assertSame(['failed', false], $this->passedEventFor(now()->subYears(17)->toDateString()));
        $this->assertSame(['failed', false], $this->passedEventFor(null));
    }

    public function test_the_document_must_match_the_profile(): void
    {
        $member = User::factory()->forTenant($this->testTenantId)->create(['first_name' => 'Sara', 'last_name' => 'Ali', 'date_of_birth' => null]);
        $check = fn (array $document) => OptionalIdentityVerificationController::checkNameDobMismatch($member->id, $this->testTenantId, $document);

        $this->assertNull($check(['verified_first_name' => 'Sara', 'verified_dob' => ['year' => 1990, 'month' => 5, 'day' => 1]]));
        $this->assertNotNull($check(['verified_first_name' => 'Sara', 'verified_dob' => ['year' => (int) now()->year - 10, 'month' => 5, 'day' => 1]]));
        $this->assertNotNull($check(['verified_first_name' => 'Omar', 'verified_dob' => ['year' => 1990, 'month' => 5, 'day' => 1]]));
    }
}
