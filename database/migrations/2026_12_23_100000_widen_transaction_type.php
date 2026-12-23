<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The code writes more transaction types than the ENUM listed (admin_grant,
 * starting_balance, community_fund, event_checkin, federation, ...). With non-strict SQL
 * mode MariaDB stored those as '', so the admin grants list was always empty and the
 * "starting balance already applied" check never matched.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('transactions', 'transaction_type')
            || Schema::getColumnType('transactions', 'transaction_type') === 'varchar') {
            return;
        }

        DB::statement("ALTER TABLE `transactions` MODIFY `transaction_type` VARCHAR(30) DEFAULT 'exchange'
            COMMENT 'Type of transaction for scoring purposes'");
    }

    public function down(): void
    {
        // Intentionally empty: going back to the ENUM would blank the newer types.
    }
};
