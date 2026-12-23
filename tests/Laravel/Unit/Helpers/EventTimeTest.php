<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Helpers;

use App\Core\TenantContext;
use App\Helpers\EventTime;
use App\Services\TenantSettingsService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\Laravel\TestCase;

class EventTimeTest extends TestCase
{
    use DatabaseTransactions;

    private function useTimezone(string $timezone): void
    {
        TenantContext::setById($this->testTenantId);
        app(TenantSettingsService::class)->set($this->testTenantId, 'general.timezone', $timezone);
    }

    public function test_arabic_email_shows_community_local_time(): void
    {
        $this->useTimezone('Africa/Cairo');
        app()->setLocale('ar');

        $this->assertSame('الاثنين 28 ديسمبر 2026، 11:00 ص', EventTime::format('2026-12-28 09:00:00'));
    }

    public function test_iso_timestamps_from_the_edit_form_are_not_shifted_twice(): void
    {
        $this->useTimezone('Africa/Cairo');
        app()->setLocale('en');

        $this->assertSame('Monday 28 December 2026, 11:00 AM', EventTime::format('2026-12-28T09:00:00.000Z'));
    }

    public function test_missing_or_invalid_timezone_is_labelled_utc(): void
    {
        app()->setLocale('en');
        foreach (['', 'Mars/Olympus'] as $timezone) {
            $this->useTimezone($timezone);
            $this->assertSame('Monday 28 December 2026, 9:00 AM (UTC)', EventTime::format('2026-12-28 09:00:00'));
        }
    }
}
