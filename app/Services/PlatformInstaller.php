<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

namespace App\Services;

use App\Services\TenantProvisioning\TenantProvisioningService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Creates what a fresh database lacks: the platform tenant, the first community
 * and the platform administrator.
 */
class PlatformInstaller
{
    /** TenantContext and SuperPanelAccess treat this id as the platform itself. */
    private const PLATFORM_TENANT_ID = 1;

    public function isInstalled(): bool
    {
        return DB::table('users')
            ->where('is_super_admin', 1)
            ->orWhere('is_god', 1)
            ->orWhereIn('role', ['super_admin', 'god'])
            ->exists();
    }

    /**
     * @param array{community: string, slug: string, timezone: string, name: string, email: string, password: string} $data
     * @return array{tenant_id: int, user_id: int}
     */
    public function install(array $data): array
    {
        $slug = TenantProvisioningService::validateSlugAvailable($data['slug']);
        if (! $slug['available']) {
            throw new \RuntimeException("The address '{$data['slug']}' cannot be used ({$slug['reason']}).");
        }

        return DB::transaction(function () use ($data): array {
            $this->ensurePlatformTenant();
            // Holding the platform row makes a second run wait, then see this one's administrator.
            DB::table('tenants')->where('id', self::PLATFORM_TENANT_ID)->lockForUpdate()->first();
            if ($this->isInstalled()) {
                throw new \RuntimeException('A platform administrator already exists.');
            }
            // People join a community, never the platform itself.
            $this->setting(self::PLATFORM_TENANT_ID, 'general.registration_mode', 'closed');
            $tenantId = $this->createCommunity($data);

            return ['tenant_id' => $tenantId, 'user_id' => $this->createAdministrator($data)];
        });
    }

    private function ensurePlatformTenant(): void
    {
        DB::table('tenants')->insertOrIgnore([
            'id' => self::PLATFORM_TENANT_ID,
            'name' => (string) config('app.name'),
            'path' => '/' . self::PLATFORM_TENANT_ID . '/',
            'depth' => 0,
            'allows_subtenants' => 1,
            'is_active' => 1,
            'features' => json_encode(TenantFeatureConfig::FEATURE_DEFAULTS),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createCommunity(array $data): int
    {
        $result = TenantHierarchyService::createTenant([
            'name' => $data['community'],
            'slug' => $data['slug'],
            'contact_email' => $data['email'],
        ], self::PLATFORM_TENANT_ID);
        if (! $result['success']) {
            throw new \RuntimeException($result['error']);
        }
        $this->setting($result['tenant_id'], 'general.timezone', $data['timezone']);

        return $result['tenant_id'];
    }

    private function createAdministrator(array $data): int
    {
        $names = preg_split('/\s+/u', $data['name'], 2);

        return (int) DB::table('users')->insertGetId([
            'tenant_id' => self::PLATFORM_TENANT_ID,
            'name' => $data['name'],
            'first_name' => $names[0],
            'last_name' => $names[1] ?? '',
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'role' => 'super_admin',
            'is_super_admin' => 1,
            'is_approved' => 1,
            'is_verified' => 1,
            'is_active' => 1,
            'status' => 'active',
            'email_verified_at' => now(),
            'onboarding_completed' => 1,
            'preferred_language' => 'ar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function setting(int $tenantId, string $key, string $value): void
    {
        DB::table('tenant_settings')->updateOrInsert(
            ['tenant_id' => $tenantId, 'setting_key' => $key],
            ['setting_value' => $value, 'setting_type' => 'string', 'updated_at' => now()]
        );
    }
}
