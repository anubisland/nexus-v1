<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace App\Support;

use Illuminate\Support\Carbon;

/** The platform is for adults: members confirm it at sign-up, and a birth date may not contradict it. */
final class MinimumAge
{
    public const YEARS = 18;

    public static function isMetBy(mixed $dateOfBirth): bool
    {
        // Exactly YYYY-MM-DD: the database stores the text as sent and would read
        // "2010-01-01 -20 years" differently from PHP.
        if (! is_string($dateOfBirth) || ! preg_match('/^\d{4}-\d{2}-\d{2}\z/', $dateOfBirth)) {
            return false;
        }
        [$year, $month, $day] = array_map(intval(...), explode('-', $dateOfBirth));

        return $year >= 1900
            && checkdate($month, $day, $year)
            && Carbon::create($year, $month, $day)->lte(now()->subYears(self::YEARS));
    }
}
