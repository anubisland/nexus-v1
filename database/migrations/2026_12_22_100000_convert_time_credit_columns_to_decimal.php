<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fractional hours (docs/PLAN.md 3.6): users.balance and transactions.amount were the
 * only INT time-credit columns; every other credit column is already DECIMAL(x,2).
 * Integer values convert exactly. No-op where the column is already decimal.
 */
return new class extends Migration
{
    /** table => [column, column definition after the type] */
    private const COLUMNS = [
        'users'        => ['balance', 'DECIMAL(10,2) DEFAULT 0.00'],
        'transactions' => ['amount', 'DECIMAL(10,2) NOT NULL'],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => [$column, $definition]) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
                continue;
            }
            if ($this->dataType($table, $column) === 'decimal') {
                continue;
            }
            DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` {$definition}");
        }
    }

    public function down(): void
    {
        // Irreversible: narrowing back to INT would silently truncate fractional balances.
    }

    private function dataType(string $table, string $column): ?string
    {
        $row = DB::selectOne(
            'SELECT DATA_TYPE AS t FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            [$table, $column]
        );

        return $row ? strtolower((string) $row->t) : null;
    }
};
