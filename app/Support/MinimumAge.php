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
        if (! is_string($dateOfBirth)) {
            return false;
        }

        try {
            return Carbon::parse($dateOfBirth)->lte(now()->subYears(self::YEARS));
        } catch (\Throwable) {
            return false;
        }
    }
}
