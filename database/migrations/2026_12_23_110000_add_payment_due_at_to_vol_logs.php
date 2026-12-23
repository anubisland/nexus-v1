<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Marks approved volunteer hours that the organisation's wallet could not cover, so they
 * are paid when it is topped up. Set only when a payment was actually owed: hours approved
 * while auto-pay was off must not be paid later.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('vol_logs', 'payment_due_at')) {
            Schema::table('vol_logs', function (Blueprint $table) {
                $table->timestamp('payment_due_at')->nullable()->after('escalation_note');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('vol_logs', 'payment_due_at')) {
            Schema::table('vol_logs', fn (Blueprint $table) => $table->dropColumn('payment_due_at'));
        }
    }
};
