<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Integration;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\Laravel\TestCase;

/**
 * Integration test: the session lifecycle a member goes through —
 * login, refresh the access token, logout, and the refresh token
 * being unusable afterwards.
 */
class AuthSessionJourneyTest extends TestCase
{
    use DatabaseTransactions;

    private function createMember(string $password): User
    {
        return User::factory()->forTenant($this->testTenantId)->create([
            'email'             => 'journey_' . uniqid() . '@example.com',
            'password_hash'     => Hash::make($password),
            'status'            => 'active',
            'is_approved'       => true,
            'email_verified_at' => now(),
        ]);
    }

    /**
     * @return array{access_token: string, refresh_token: string}
     */
    private function login(User $user, string $password): array
    {
        $response = $this->apiPost('/auth/login', [
            'email'    => $user->email,
            'password' => $password,
        ]);

        $response->assertStatus(200);
        $this->assertSame($user->id, $response->json('user.id'));
        $this->assertSame($this->testTenantId, (int) $response->json('user.tenant_id'));

        return [
            'access_token'  => (string) $response->json('access_token'),
            'refresh_token' => (string) $response->json('refresh_token'),
        ];
    }

    public function test_refresh_token_issues_new_access_token(): void
    {
        $user = $this->createMember('Journey-pass-123');
        $tokens = $this->login($user, 'Journey-pass-123');

        $response = $this->apiPost('/auth/refresh-token', [
            'refresh_token' => $tokens['refresh_token'],
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true, 'token_type' => 'Bearer']);
        $this->assertNotEmpty($response->json('access_token'));
    }

    public function test_access_token_cannot_be_used_as_refresh_token(): void
    {
        $user = $this->createMember('Journey-pass-123');
        $tokens = $this->login($user, 'Journey-pass-123');

        $response = $this->apiPost('/auth/refresh-token', [
            'refresh_token' => $tokens['access_token'],
        ]);

        $response->assertStatus(401);
    }

    public function test_logout_revokes_refresh_token(): void
    {
        $user = $this->createMember('Journey-pass-123');
        $tokens = $this->login($user, 'Journey-pass-123');

        $logout = $this->apiPost(
            '/auth/logout',
            ['refresh_token' => $tokens['refresh_token']],
            ['Authorization' => 'Bearer ' . $tokens['access_token']]
        );

        $logout->assertStatus(200);
        $logout->assertJson(['success' => true, 'refresh_token_revoked' => true]);

        $refresh = $this->apiPost('/auth/refresh-token', [
            'refresh_token' => $tokens['refresh_token'],
        ]);

        $refresh->assertStatus(401);
    }

    public function test_refresh_token_is_rejected_once_user_is_suspended(): void
    {
        $user = $this->createMember('Journey-pass-123');
        $tokens = $this->login($user, 'Journey-pass-123');

        $user->update(['status' => 'suspended']);

        $response = $this->apiPost('/auth/refresh-token', [
            'refresh_token' => $tokens['refresh_token'],
        ]);

        $response->assertStatus(403);
    }
}
