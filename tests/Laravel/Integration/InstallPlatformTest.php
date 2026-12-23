<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Integration;

use App\Services\TenantHierarchyService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\Laravel\TestCase;

class InstallPlatformTest extends TestCase
{
    use DatabaseTransactions;

    private const PASSWORD = 'Test-Only-Pass-123';

    protected function setUp(): void
    {
        parent::setUp();
        DB::table('users')->update(['is_super_admin' => 0, 'is_god' => 0, 'role' => 'member']);
    }

    private function install(string $password = self::PASSWORD, string $slug = 'amal-test', ?string $repeat = null)
    {
        return $this->artisan('platform:install', [
            '--community' => 'جمعية الأمل', '--slug' => $slug, '--timezone' => 'Africa/Cairo',
            '--name' => 'سارة علي حسن', '--email' => 'Owner@Example.org',
        ])
            ->expectsQuestion('Password (12+ characters: upper and lower case, a number, a symbol)', $password)
            ->expectsQuestion('Repeat the password', $repeat ?? $password);
    }

    public function test_administrator_can_sign_in_and_manage_the_new_community(): void
    {
        $this->install()->assertSuccessful();

        $community = DB::table('tenants')->where('slug', 'amal-test')->first();
        $this->assertSame([1, "/1/{$community->id}/"], [(int) $community->parent_id, $community->path]);
        $this->assertTrue(DB::table('categories')->where('tenant_id', $community->id)->where('name', 'العمل المجتمعي')->exists());
        $this->assertSame('Africa/Cairo', DB::table('tenant_settings')
            ->where('tenant_id', $community->id)->where('setting_key', 'general.timezone')->value('setting_value'));

        $user = DB::table('users')->where('email', 'owner@example.org')->first();
        $this->assertSame([1, 1, 'سارة', 'علي حسن'], [(int) $user->tenant_id, (int) $user->is_super_admin, $user->first_name, $user->last_name]);
        $this->assertTrue(password_verify(self::PASSWORD, $user->password_hash));
    }

    public function test_it_refuses_to_run_twice(): void
    {
        $this->install()->assertSuccessful();

        $this->artisan('platform:install')->expectsOutputToContain('already exists')->assertFailed();
        $this->assertSame(1, DB::table('users')->where('is_super_admin', 1)->count());
    }

    public function test_bad_input_creates_nothing(): void
    {
        $before = DB::table('tenants')->count();

        $this->install(password: 'weak')->assertFailed();
        $this->install(repeat: 'Different-Pass-123')->assertFailed();
        $this->install(slug: 'admin')->assertFailed();
        $this->install(slug: 'Not A Slug')->assertFailed();

        $this->assertSame($before, DB::table('tenants')->count());
        $this->assertFalse(DB::table('users')->where('email', 'owner@example.org')->exists());
    }

    public function test_a_database_error_does_not_print_the_password_hash(): void
    {
        // This email already belongs to an ordinary member of the platform tenant.
        DB::table('tenants')->insertOrIgnore(['id' => 1, 'name' => 'Platform', 'path' => '/1/', 'allows_subtenants' => 1]);
        DB::table('users')->insert([
            'tenant_id' => 1, 'name' => 'Member', 'first_name' => 'Member', 'last_name' => 'One', 'email' => 'owner@example.org',
            'password_hash' => 'x', 'role' => 'member', 'status' => 'active', 'created_at' => now(),
        ]);

        $this->install()
            ->expectsOutputToContain('Nothing was created. Database error')
            ->doesntExpectOutputToContain('$argon2')
            ->assertFailed();
        $this->assertFalse(DB::table('tenants')->where('slug', 'amal-test')->exists());
    }

    public function test_later_communities_cannot_take_the_address_of_a_site_page(): void
    {
        $this->install()->assertSuccessful();
        $id = (int) DB::table('tenants')->where('slug', 'amal-test')->value('id');

        $this->assertStringContainsString('reserved', TenantHierarchyService::createTenant(['name' => 'Events', 'slug' => 'events'], 1)['error']);
        $this->assertStringContainsString('reserved', TenantHierarchyService::updateTenant($id, ['slug' => 'wallet'])['error']);
    }
}
