<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Add 'deleted' to users.status.
 *
 * Deleting a user now anonymises the row (App\Services\UserAnonymizer) instead
 * of removing it, so financial and audit history survives. The anonymised row
 * needs a status that every "active members" query already excludes.
 */
return new class extends Migration {
    private const WITH_DELETED = "enum('active','inactive','suspended','banned','pending','deleted') DEFAULT 'active'";
    private const WITHOUT_DELETED = "enum('active','inactive','suspended','banned','pending') DEFAULT 'active'";

    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'status')) {
            return;
        }
        if (str_contains($this->statusColumnType(), "'deleted'")) {
            return;
        }

        DB::statement('ALTER TABLE `users` MODIFY `status` ' . self::WITH_DELETED);
    }

    public function down(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'status')) {
            return;
        }
        if (! str_contains($this->statusColumnType(), "'deleted'")) {
            return;
        }

        // Anonymised rows must keep a non-active status when the value is removed.
        DB::table('users')->where('status', 'deleted')->update(['status' => 'inactive']);
        DB::statement('ALTER TABLE `users` MODIFY `status` ' . self::WITHOUT_DELETED);
    }

    private function statusColumnType(): string
    {
        $row = DB::selectOne(
            "SELECT COLUMN_TYPE AS t FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'users' AND COLUMN_NAME = 'status'"
        );

        return (string) ($row->t ?? '');
    }
};
