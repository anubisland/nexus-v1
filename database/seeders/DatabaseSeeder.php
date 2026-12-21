<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Seeds the test tenant (hour-timebank, tenant_id=2) with hand-written
     * Arabic demo members, listings, and events for local development.
     */
    public function run(): void
    {
        // Seed the hour-timebank tenant first (categories, settings, admin)
        $this->call(TenantSeeder::class);

        // Arabic local-charity demo content (idempotent, tenant 2 only)
        $this->call(ArabicDemoSeeder::class);
    }
}
