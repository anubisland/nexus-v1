<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Ports legacy migrations/2026_03_29_add_tenant_id_to_notification_queue.sql.
 *
 * The schema dump (used for every fresh install) lacks notification_queue.tenant_id,
 * while NotificationDispatcher inserts it, so every queued notification failed on a
 * freshly built database. Idempotent: no-op where the legacy SQL already ran.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notification_queue') || Schema::hasColumn('notification_queue', 'tenant_id')) {
            return;
        }

        DB::statement('ALTER TABLE notification_queue ADD COLUMN tenant_id INT NULL AFTER user_id');

        // Backfill from the owning user; rows without a user cannot be attributed to a tenant.
        DB::statement('UPDATE notification_queue q JOIN users u ON q.user_id = u.id SET q.tenant_id = u.tenant_id WHERE q.tenant_id IS NULL');
        $orphans = DB::table('notification_queue')->whereNull('tenant_id')->count();
        if ($orphans > 0) {
            Log::warning('notification_queue: deleting rows whose user no longer exists', ['count' => $orphans]);
            DB::statement('DELETE FROM notification_queue WHERE tenant_id IS NULL');
        }

        DB::statement('ALTER TABLE notification_queue MODIFY COLUMN tenant_id INT NOT NULL');
        DB::statement('ALTER TABLE notification_queue ADD INDEX idx_nq_tenant_status_frequency (tenant_id, status, frequency)');
    }

    public function down(): void
    {
        if (! Schema::hasTable('notification_queue') || ! Schema::hasColumn('notification_queue', 'tenant_id')) {
            return;
        }

        DB::statement('ALTER TABLE notification_queue DROP INDEX idx_nq_tenant_status_frequency');
        DB::statement('ALTER TABLE notification_queue DROP COLUMN tenant_id');
    }
};
