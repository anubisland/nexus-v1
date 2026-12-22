<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace Tests\Laravel\Feature\Services;

use App\Models\User;
use App\Services\UserAnonymizer;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\Laravel\TestCase;

/**
 * Deleting a user anonymises the row and keeps financial/audit history
 * instead of cascade-deleting it (PLAN 3.2 / ROADMAP TD10).
 */
class UserAnonymizerTest extends TestCase
{
    use DatabaseTransactions;

    private function makeMember(int $tenantId, string $password = 'secret123'): User
    {
        return User::factory()->forTenant($tenantId)->create([
            'email'             => 'anon_' . uniqid() . '@example.com',
            'password_hash'     => Hash::make($password),
            'phone'             => '+1 555 123 4567',
            'bio'               => 'Personal bio',
            'location'          => 'Somewhere',
            'status'            => 'active',
            'is_approved'       => true,
            'email_verified_at' => now(),
        ]);
    }

    private function makeOtherTenant(): int
    {
        return (int) DB::table('tenants')->insertGetId([
            'name'       => 'Other Coop',
            'slug'       => 'anon-other-' . uniqid(),
            'is_active'  => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function makeTransaction(int $tenantId, int $senderId, int $receiverId): int
    {
        return (int) DB::table('transactions')->insertGetId([
            'tenant_id'   => $tenantId,
            'sender_id'   => $senderId,
            'receiver_id' => $receiverId,
            'amount'      => 2,
            'description' => 'Gardening help',
            'created_at'  => now(),
        ]);
    }

    public function test_pii_is_cleared_and_status_is_deleted(): void
    {
        $user = $this->makeMember($this->testTenantId);
        $originalEmail = $user->email;

        $this->assertTrue(UserAnonymizer::anonymize($user->id, $this->testTenantId));

        $row = DB::table('users')->where('id', $user->id)->first();
        $this->assertNotNull($row, 'users row must be kept, not deleted');
        $this->assertSame(UserAnonymizer::STATUS_DELETED, $row->status);
        $this->assertSame('deleted-' . $user->id . '@invalid.local', $row->email);
        $this->assertNotSame($originalEmail, $row->email);
        $this->assertNull($row->phone);
        $this->assertNull($row->bio);
        $this->assertNull($row->location);
        $this->assertNull($row->password_hash);
        $this->assertNull($row->username);
        $this->assertSame(0, (int) $row->totp_enabled);
        $this->assertNotNull($row->anonymized_at);
        $this->assertNotNull($row->deleted_at);
    }

    public function test_financial_rows_are_kept(): void
    {
        $user  = $this->makeMember($this->testTenantId);
        $other = $this->makeMember($this->testTenantId);
        $sent     = $this->makeTransaction($this->testTenantId, $user->id, $other->id);
        $received = $this->makeTransaction($this->testTenantId, $other->id, $user->id);

        UserAnonymizer::anonymize($user->id, $this->testTenantId);

        $this->assertDatabaseHas('transactions', ['id' => $sent, 'sender_id' => $user->id, 'amount' => 2]);
        $this->assertDatabaseHas('transactions', ['id' => $received, 'receiver_id' => $user->id, 'amount' => 2]);
    }

    public function test_tokens_and_sessions_are_revoked(): void
    {
        $user = $this->makeMember($this->testTenantId);
        $user->createToken('test');

        UserAnonymizer::anonymize($user->id, $this->testTenantId);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_type' => User::class,
            'tokenable_id'   => $user->id,
        ]);
        $this->assertDatabaseHas('revoked_tokens', ['jti' => 'global_revoke_' . $user->id]);
    }

    public function test_login_is_blocked_after_anonymisation(): void
    {
        $user = $this->makeMember($this->testTenantId);
        $email = $user->email;

        UserAnonymizer::anonymize($user->id, $this->testTenantId);

        $this->apiPost('/auth/login', ['email' => $email, 'password' => 'secret123'])
            ->assertStatus(401);
        $this->apiPost('/auth/login', [
            'email'    => 'deleted-' . $user->id . '@invalid.local',
            'password' => 'secret123',
        ])->assertStatus(401);
    }

    public function test_other_tenants_are_untouched(): void
    {
        $otherTenantId = $this->makeOtherTenant();
        $user     = $this->makeMember($this->testTenantId);
        $outsider = $this->makeMember($otherTenantId);

        // Wrong tenant: nothing happens to the target user.
        $this->assertFalse(UserAnonymizer::anonymize($user->id, $otherTenantId));
        $this->assertSame('active', DB::table('users')->where('id', $user->id)->value('status'));

        UserAnonymizer::anonymize($user->id, $this->testTenantId);

        $row = DB::table('users')->where('id', $outsider->id)->first();
        $this->assertSame('active', $row->status);
        $this->assertSame($outsider->email, $row->email);
        $this->assertSame('Personal bio', $row->bio);
    }

    public function test_admin_delete_anonymises_instead_of_deleting(): void
    {
        $admin  = User::factory()->forTenant($this->testTenantId)->admin()->create();
        $member = $this->makeMember($this->testTenantId);
        $other  = $this->makeMember($this->testTenantId);
        $txId   = $this->makeTransaction($this->testTenantId, $member->id, $other->id);
        Sanctum::actingAs($admin);

        $this->apiDelete('/v2/admin/users/' . $member->id)->assertStatus(200);

        $this->assertSame(
            UserAnonymizer::STATUS_DELETED,
            DB::table('users')->where('id', $member->id)->value('status')
        );
        $this->assertDatabaseHas('transactions', ['id' => $txId]);
    }
}
