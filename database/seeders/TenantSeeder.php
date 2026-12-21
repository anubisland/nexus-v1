<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantSeeder extends Seeder
{
    /**
     * Seed the hour-timebank tenant (tenant_id=2) with categories,
     * settings, and an admin user.
     */
    public function run(): void
    {
        $tenantId = 2;

        // Ensure the tenant row exists
        DB::table('tenants')->updateOrInsert(
            ['id' => $tenantId],
            [
                'name'       => 'بنك الوقت المجتمعي',
                'slug'       => 'hour-timebank',
                'domain'     => null, // no custom domain: tenants.domain is trusted for CORS/redirects
                'is_active'  => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );

        // Seed default categories (Arabic names, stable ASCII slugs).
        // Older seeds stored English names; rename those rows in place so
        // listings keep their category_id.
        $categories = [
            'home-garden'           => ['Home & Garden', 'المنزل والحديقة'],
            'technology'            => ['Technology', 'التقنية والأجهزة'],
            'education-tutoring'    => ['Education & Tutoring', 'التعليم والدروس'],
            'health-wellness'       => ['Health & Wellness', 'الصحة والرعاية'],
            'transport'             => ['Transport', 'النقل والتوصيل'],
            'creative-arts'         => ['Creative & Arts', 'الحرف والفنون'],
            'professional-services' => ['Professional Services', 'خدمات مهنية'],
            'community'             => ['Community', 'العمل المجتمعي'],
        ];

        $sort = 0;
        foreach ($categories as $slug => [$legacyName, $name]) {
            DB::table('categories')
                ->where('tenant_id', $tenantId)
                ->where('name', $legacyName)
                ->update(['name' => $name]);

            DB::table('categories')->updateOrInsert(
                ['tenant_id' => $tenantId, 'name' => $name],
                [
                    'slug'       => $slug,
                    'sort_order' => $sort++,
                    'is_active'  => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }

        // Seed tenant settings
        $settings = [
            'site_name'          => 'بنك الوقت المجتمعي',
            'currency_name'      => 'ساعات',
            'currency_symbol'    => 'س',
            'default_balance'    => '5.00',
            'registration_mode'  => 'open',
            'theme'              => 'default',
        ];

        foreach ($settings as $key => $value) {
            DB::table('tenant_settings')->updateOrInsert(
                ['tenant_id' => $tenantId, 'setting_key' => $key],
                [
                    'setting_value' => $value,
                    'setting_type' => 'string',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }

        // Create admin user for the test tenant (skip if already exists)
        $adminExists = DB::table('users')
            ->where('tenant_id', $tenantId)
            ->where('email', 'admin@hour-timebank.test')
            ->exists();

        if (!$adminExists) {
            User::factory()
                ->admin()
                ->forTenant($tenantId)
                ->create([
                    'first_name'    => 'مدير',
                    'last_name'     => 'المجتمع',
                    'name'          => 'مدير المجتمع',
                    'email'         => 'admin@hour-timebank.test',
                ]);
        }
    }
}
