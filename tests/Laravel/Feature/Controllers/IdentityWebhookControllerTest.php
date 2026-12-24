<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Feature\Controllers;

use Tests\Laravel\TestCase;
use App\Models\User;
use App\Services\Identity\IdentityProviderRegistry;
use App\Services\Identity\IdentityVerificationSessionService;
use App\Services\Identity\MockIdentityProvider;
use App\Services\Identity\RegistrationOrchestrationService;
use App\Services\Identity\RegistrationPolicyService;
use App\Services\TenantSettingsService;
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

    // ------------------------------------------------------------------
    //  Applying the result
    // ------------------------------------------------------------------

    private const DOCUMENT = [
        'verified_first_name' => 'Sara',
        'verified_last_name' => 'Ali',
        'verified_dob' => ['year' => 1990, 'month' => 5, 'day' => 1],
    ];

    protected function tearDown(): void
    {
        IdentityProviderRegistry::reset();
        // The settings cache outlives the rolled-back rows
        app(TenantSettingsService::class)->clearCacheForTenant($this->testTenantId);
        parent::tearDown();
    }

    /** A member with a running check, whose document shows these details. */
    private function memberWithDocument(array $details, array $member = []): User
    {
        $provider = new class extends MockIdentityProvider {
            public array $details = [];

            public function getSessionStatus(string $providerSessionId): array
            {
                return array_merge(parent::getSessionStatus($providerSessionId), $this->details);
            }
        };
        $provider->details = $details;
        IdentityProviderRegistry::has('mock'); // the built-in providers must be registered first
        IdentityProviderRegistry::register($provider);

        $user = User::factory()->forTenant($this->testTenantId)->create(['first_name' => 'Sara', 'last_name' => 'Ali']);
        DB::table('users')->where('id', $user->id)->update($member + ['date_of_birth' => '1990-05-01', 'verification_status' => 'none']);
        DB::table('identity_verification_sessions')->insert([
            'tenant_id' => $this->testTenantId, 'user_id' => $user->id, 'provider_slug' => 'mock',
            'provider_session_id' => 'mock_' . $user->id, 'verification_level' => 'document_only',
            'status' => 'processing', 'updated_at' => now()->subHour(),
        ]);

        return $user;
    }

    private function sendPassedEvent(User $user): void
    {
        $this->apiPost('/v2/webhooks/identity/mock', ['session_id' => 'mock_' . $user->id, 'result' => 'passed'])->assertOk();
    }

    private function assertResult(User $user, string $sessionStatus, bool $hasBadge, string $accountStatus): void
    {
        $this->assertSame($sessionStatus, DB::table('identity_verification_sessions')->where('user_id', $user->id)->value('status'));
        $this->assertSame($hasBadge, DB::table('member_verification_badges')->where('user_id', $user->id)->where('badge_type', 'id_verified')->exists());
        $this->assertSame($accountStatus, DB::table('users')->where('id', $user->id)->value('verification_status'));
    }

    public function test_a_matching_adult_document_verifies_the_member(): void
    {
        $user = $this->memberWithDocument(self::DOCUMENT);
        $this->sendPassedEvent($user);

        $this->assertResult($user, 'passed', true, 'passed');
        $this->assertStringNotContainsString('1990', (string) DB::table('identity_verification_sessions')->where('user_id', $user->id)->value('result_summary'));
    }

    public function test_a_refused_document_gives_no_badge_and_does_not_lock_the_member_out(): void
    {
        $refused = [
            'no details' => [],
            'no birth date' => ['verified_dob' => null] + self::DOCUMENT,
            'another name' => ['verified_last_name' => 'Omar'] + self::DOCUMENT,
            'another birth date' => ['verified_dob' => '1991-05-01'] + self::DOCUMENT,
            'under 18' => ['verified_dob' => now()->subYears(17)->toDateString()] + self::DOCUMENT,
        ];
        foreach ($refused as $details) {
            $user = $this->memberWithDocument($details);
            $this->sendPassedEvent($user);
            $this->sendPassedEvent($user); // Sent again: not reported twice
            $this->assertResult($user, 'failed', false, 'none');
            $this->assertSame(1, DB::table('identity_verification_events')->where('user_id', $user->id)->count());
        }
    }

    public function test_a_refused_sign_up_check_is_not_activated_by_the_fallback(): void
    {
        RegistrationPolicyService::upsertPolicy($this->testTenantId, [
            'registration_mode' => 'verified_identity', 'verification_provider' => 'mock', 'verification_level' => 'document_only',
            'post_verification' => 'activate', 'fallback_mode' => 'native_registration',
        ]);
        $user = $this->memberWithDocument(
            ['verified_dob' => now()->subYears(17)->toDateString()] + self::DOCUMENT,
            ['verification_status' => 'pending', 'is_approved' => 0]
        );
        $this->sendPassedEvent($user);

        $this->assertResult($user, 'failed', false, 'failed');
        $this->assertSame(0, (int) DB::table('users')->where('id', $user->id)->value('is_approved'));
    }

    public function test_a_passed_check_does_not_reopen_a_suspended_account(): void
    {
        RegistrationPolicyService::upsertPolicy($this->testTenantId, [
            'registration_mode' => 'verified_identity', 'verification_provider' => 'mock', 'verification_level' => 'document_only',
            'post_verification' => 'limited_access',
        ]);
        foreach (['none', 'pending'] as $verificationStatus) {
            $user = $this->memberWithDocument(self::DOCUMENT, ['verification_status' => $verificationStatus, 'status' => 'suspended']);
            $this->sendPassedEvent($user);
            $this->assertSame('suspended', DB::table('users')->where('id', $user->id)->value('status'));
        }
    }

    public function test_a_passed_check_does_not_override_an_administrators_rejection(): void
    {
        $user = $this->memberWithDocument(self::DOCUMENT, ['verification_status' => 'pending', 'is_approved' => 0]);
        $sessionId = (int) DB::table('identity_verification_sessions')->where('user_id', $user->id)->value('id');
        RegistrationOrchestrationService::adminReview($sessionId, $user->id, 'reject');
        DB::table('identity_verification_sessions')->where('id', $sessionId)->update(['completed_at' => now()->subYear()]);
        IdentityVerificationSessionService::purgeOldSessions();

        $this->sendPassedEvent($user);

        $this->assertResult($user, 'failed', false, 'failed');
        $this->assertSame(0, (int) DB::table('users')->where('id', $user->id)->value('is_approved'));

        $this->expectExceptionMessage('An administrator rejected this member.');
        RegistrationOrchestrationService::initiateVerification($user->id, $this->testTenantId);
    }

    public function test_an_approval_lifts_the_rejection_from_all_of_the_members_checks(): void
    {
        $user = $this->memberWithDocument(self::DOCUMENT, ['verification_status' => 'pending']);
        $reviewedId = DB::table('identity_verification_sessions')->insertGetId([
            'tenant_id' => $this->testTenantId, 'user_id' => $user->id, 'provider_slug' => 'mock',
            'provider_session_id' => 'mock_reviewed', 'verification_level' => 'document_only', 'status' => 'processing',
        ]);
        $running = fn () => DB::table('identity_verification_sessions')->where('provider_session_id', 'mock_' . $user->id)->value('status');

        RegistrationOrchestrationService::adminReview($reviewedId, $user->id, 'reject');
        $this->sendPassedEvent($user);
        $this->assertSame('failed', $running());

        RegistrationOrchestrationService::adminReview($reviewedId, $user->id, 'approve');
        $this->sendPassedEvent($user);
        $this->assertSame('passed', $running());

        // An older answer does not undo the approval
        $this->assertSame('passed', RegistrationOrchestrationService::handleVerificationResult($reviewedId, 'processing', []));
        $this->assertSame('passed', DB::table('identity_verification_sessions')->where('id', $reviewedId)->value('status'));
    }

    public function test_the_hourly_job_completes_a_sign_up_check(): void
    {
        $user = $this->memberWithDocument(self::DOCUMENT, ['verification_status' => 'pending', 'date_of_birth' => null]);

        $this->artisan('nexus:identity:poll-stuck')->assertExitCode(0);

        $this->assertResult($user, 'passed', true, 'passed');
    }
}
