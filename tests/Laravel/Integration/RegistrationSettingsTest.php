<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Integration;

use App\Models\User;
use App\Services\Auth\SocialAuthService;
use App\Services\Identity\RegistrationPolicyService;
use App\Services\TenantSettingsService;
use App\Services\UserService;
use App\Support\MinimumAge;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\Laravel\TestCase;

/** The sign-up settings an administrator saves must decide who can join. */
class RegistrationSettingsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // The settings cache outlives the rolled-back rows
        $this->beforeApplicationDestroyed(fn () => app(TenantSettingsService::class)->clearCacheForTenant($this->testTenantId));
        DB::table('tenant_registration_policies')->where('tenant_id', $this->testTenantId)->delete();
        $this->setting('registration_mode', 'open');
    }

    private function setting(string $key, string $value): void
    {
        app(TenantSettingsService::class)->set($this->testTenantId, 'general.' . $key, $value);
    }

    private function signUp(string $email, ?string $inviteCode = null)
    {
        return $this->apiPost('/v2/auth/register', array_filter([
            'first_name' => 'Sara', 'last_name' => 'Ali', 'email' => $email,
            'password' => 'SecurePass123!', 'invite_code' => $inviteCode, 'terms_accepted' => true,
        ]));
    }

    private function userExists(string $email): bool
    {
        return DB::table('users')->where('tenant_id', $this->testTenantId)->where('email', $email)->exists();
    }

    public function test_open_community_accepts_and_closed_community_refuses(): void
    {
        $this->signUp('first@example.org')->assertStatus(201);
        // Creating a table while signing someone up would commit whatever is open
        $this->assertTrue(DB::getPdo()->inTransaction());

        $this->setting('registration_mode', 'closed');

        $this->signUp('second@example.org')->assertStatus(422);
        $this->assertFalse($this->userExists('second@example.org'));
        // Asked by the sign-up form, so without signing in
        $this->apiGet('/v2/auth/registration-info')->assertOk()->assertJsonPath('data.registration_mode', 'closed');
    }

    public function test_sign_up_needs_the_terms_and_age_confirmation(): void
    {
        $this->apiPost('/v2/auth/register', [
            'first_name' => 'Sara', 'last_name' => 'Ali', 'email' => 'young@example.org', 'password' => 'SecurePass123!',
        ])->assertStatus(422)->assertSee(__('api.reg_terms_required'));
        $this->assertFalse($this->userExists('young@example.org'));
    }

    public function test_a_birth_date_under_18_is_refused(): void
    {
        $this->assertTrue(MinimumAge::isMetBy(now()->subYears(18)->toDateString()));
        foreach ([now()->subYears(18)->addDay()->toDateString(), now()->addYear()->toDateString(), 'not a date', '2010-01-01 00:00:00 -20 years', '30 years ago', '1990-02-31', ['2000-01-01']] as $date) {
            $this->assertFalse(MinimumAge::isMetBy($date));
        }
        $this->assertFalse(UserService::validateProfileUpdate(['date_of_birth' => now()->subYears(17)->toDateString()]));
        $this->assertTrue(UserService::validateProfileUpdate(['date_of_birth' => '1990-05-01']));

        $member = User::factory()->forTenant($this->testTenantId)->create();
        Sanctum::actingAs($member, ['*']);
        $this->apiPut('/v2/users/me', ['date_of_birth' => '2010-01-01 00:00:00 -20 years'])->assertStatus(422);
        $this->assertNull(DB::table('users')->where('id', $member->id)->value('date_of_birth'));
        $this->apiPost('/v2/identity/save-dob', ['date_of_birth' => ['2000-01-01']])->assertStatus(422);
        $this->apiPost('/v2/identity/save-dob', ['date_of_birth' => now()->subYears(17)->toDateString()])->assertStatus(422);
        $this->apiPost('/v2/identity/save-dob', ['date_of_birth' => '1990-05-01'])->assertOk();

        // A birth date stored before the rule existed
        DB::table('users')->where('id', $member->id)->update(['date_of_birth' => now()->subYears(17)->toDateString()]);
        $this->apiPost('/v2/identity/start')->assertStatus(422)->assertSee(__('api_controllers_2.identity.must_be_18'));
    }

    public function test_an_invite_code_lets_in_one_person_only(): void
    {
        $this->setting('registration_mode', 'invite_only');
        DB::table('tenant_invite_codes')->insert([
            'tenant_id' => $this->testTenantId, 'code' => 'GOODCODE',
            'created_by' => User::factory()->forTenant($this->testTenantId)->create()->id,
            'max_uses' => 1, 'uses_count' => 0, 'is_active' => 1,
        ]);

        // Three requests at most: sign-up is limited to three per five minutes
        $this->apiPost('/v2/auth/register', [
            'first_name' => 'Sara', 'last_name' => 'Ali', 'email' => 'none@example.org',
            'password' => 'SecurePass123!', 'invite_code' => ['GOODCODE'], 'terms_accepted' => true,
        ])->assertStatus(422);
        $this->signUp('one@example.org', 'goodcode')->assertStatus(201);
        $this->signUp('two@example.org', 'GOODCODE')->assertStatus(422);

        $this->assertSame([false, true, false], array_map($this->userExists(...), ['none@example.org', 'one@example.org', 'two@example.org']));
    }

    public function test_login_waits_for_email_and_approval_when_the_settings_ask_for_them(): void
    {
        $service = app(TenantSettingsService::class);
        $user = ['role' => 'member', 'tenant_id' => $this->testTenantId, 'is_approved' => 0, 'email_verified_at' => null];

        $this->setting('email_verification', 'true');
        $this->setting('admin_approval', 'true');
        $this->assertSame('AUTH_EMAIL_NOT_VERIFIED', $service->checkLoginGatesForUser($user)['code']);
        $user['email_verified_at'] = now();
        $this->assertSame('AUTH_ACCOUNT_PENDING_APPROVAL', $service->checkLoginGatesForUser($user)['code']);
        $user['is_approved'] = 1;
        $this->assertNull($service->checkLoginGatesForUser($user));
    }

    public function test_a_saved_policy_and_the_settings_page_agree(): void
    {
        RegistrationPolicyService::upsertPolicy($this->testTenantId, ['registration_mode' => 'invite_only']);
        $this->assertSame('invite_only', RegistrationPolicyService::getEffectivePolicy($this->testTenantId)['registration_mode']);

        RegistrationPolicyService::upsertPolicy($this->testTenantId, ['registration_mode' => 'open']);
        $this->assertSame('open', RegistrationPolicyService::getEffectivePolicy($this->testTenantId)['registration_mode']);

        $this->setting('registration_mode', 'closed');
        $this->assertSame('closed', RegistrationPolicyService::getEffectivePolicy($this->testTenantId)['registration_mode']);
    }

    public function test_members_added_by_staff_can_sign_in(): void
    {
        $this->setting('email_verification', 'true');
        $this->setting('admin_approval', 'true');
        $id = User::createWithTenant(['first_name' => 'Omar', 'email' => 'added@example.org', 'password' => 'SecurePass123!'], $this->testTenantId);

        $this->assertNull(app(TenantSettingsService::class)->checkLoginGatesForUser((array) DB::table('users')->find($id)));
    }

    public function test_social_login_does_not_create_accounts_in_a_restricted_community(): void
    {
        $this->setting('registration_mode', 'closed');
        $provider = new class {
            public function getId() { return 'provider-1'; }
            public function getEmail() { return 'social@example.org'; }
        };

        try {
            app(SocialAuthService::class)->findOrCreateFromOauth('google', $provider, $this->testTenantId, isSignUp: true);
            $this->fail('An account was created.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('does not accept new accounts', $e->getMessage());
        }
        $this->assertFalse($this->userExists('social@example.org'));
    }
}
