<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use App\Services\MetricsService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\Laravel\TestCase;

/**
 * MetricsService is tenant-scoped (tenant id is the first argument) and
 * stores events in metrics(event, data JSON) — tested against the real DB.
 */
class MetricsServiceTest extends TestCase
{
    use DatabaseTransactions;

    private MetricsService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new MetricsService();
    }

    public function test_store_inserts_metric(): void
    {
        $this->service->store($this->testTenantId, 'page_load_time', 1.5, ['page' => 'home']);

        $row = DB::table('metrics')
            ->where('tenant_id', $this->testTenantId)
            ->where('event', 'page_load_time')
            ->orderByDesc('id')
            ->first();

        $this->assertNotNull($row);
        $data = json_decode($row->data, true);
        $this->assertSame(1.5, (float) $data['value']);
        $this->assertSame(['page' => 'home'], $data['tags']);
    }

    public function test_record_stores_null_data_when_empty(): void
    {
        $this->service->record($this->testTenantId, 'counter_empty');

        $row = DB::table('metrics')
            ->where('tenant_id', $this->testTenantId)
            ->where('event', 'counter_empty')
            ->first();

        $this->assertNotNull($row);
        $this->assertNull($row->data);
    }

    public function test_getSummary_returns_aggregates(): void
    {
        $this->service->record($this->testTenantId, 'summary_a');
        $this->service->record($this->testTenantId, 'summary_a');
        $this->service->record($this->testTenantId, 'summary_b');

        $result = $this->service->getSummary($this->testTenantId, 'day');

        $this->assertSame('day', $result['period']);
        $this->assertGreaterThanOrEqual(3, $result['total_events']);
        $this->assertSame(2, (int) $result['events_by_type']['summary_a']);
        $this->assertSame(1, (int) $result['events_by_type']['summary_b']);
    }

    public function test_getSummary_with_date_range_excludes_outside_rows(): void
    {
        $this->service->record($this->testTenantId, 'ranged_event');

        $result = $this->service->getSummary($this->testTenantId, 'week', '2020-01-01', '2020-03-01');

        $this->assertArrayNotHasKey('ranged_event', $result['events_by_type']);
        $this->assertStringStartsWith('2020-01-01', $result['start']);
    }

    public function test_getTimeSeries_returns_recent_values_for_tenant_only(): void
    {
        $this->service->record($this->testTenantId, 'series_metric', ['value' => 1.0]);
        $this->service->record(999, 'series_metric', ['value' => 2.0]);

        $result = $this->service->getTimeSeries($this->testTenantId, 'series_metric', 10);

        $this->assertCount(1, $result);
        $this->assertSame($this->testTenantId, (int) $result[0]['tenant_id']);
    }
}
