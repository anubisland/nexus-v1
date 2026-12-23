<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace App\Helpers;

use App\Core\TenantContext;
use App\Services\TenantSettingsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Formats event times for emails and notifications.
 *
 * Event times are stored in UTC. The website converts them in the browser, but an
 * email cannot, so it uses the community's timezone (tenant setting general.timezone)
 * and the current locale. Without a configured timezone the text says "UTC" so that
 * nobody mistakes it for local time.
 */
class EventTime
{
    public static function format(string $storedTime): string
    {
        $timezone = self::timezone();
        $text = Carbon::parse($storedTime, 'UTC')
            ->setTimezone($timezone)
            ->locale(app()->getLocale())
            ->isoFormat('dddd D MMMM YYYY, h:mm A');

        if (str_starts_with(app()->getLocale(), 'ar')) {
            $text = str_replace(',', '،', $text);
        }

        return $timezone === 'UTC' ? $text . ' (UTC)' : $text;
    }

    private static function timezone(): string
    {
        $configured = trim((string) app(TenantSettingsService::class)
            ->get(TenantContext::getId(), 'general.timezone', ''));

        if ($configured === '') {
            return 'UTC';
        }
        if (! in_array($configured, \DateTimeZone::listIdentifiers(), true)) {
            Log::warning('[EventTime] invalid tenant timezone, using UTC', [
                'tenant_id' => TenantContext::getId(), 'timezone' => $configured,
            ]);

            return 'UTC';
        }

        return $configured;
    }
}
