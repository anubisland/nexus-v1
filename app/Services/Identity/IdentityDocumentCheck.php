<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace App\Services\Identity;

use App\I18n\LocaleContext;
use App\Support\MinimumAge;
use Illuminate\Support\Facades\DB;

/** Decides whether a genuine ID document belongs to this member and shows an adult. */
final class IdentityDocumentCheck
{
    /**
     * @param array $details The provider's verified_first_name, verified_last_name and verified_dob
     * @return string|null Why the document is refused, in the member's language, or null if it is accepted
     */
    public static function refusalReason(int $userId, int $tenantId, array $details): ?string
    {
        $user = DB::table('users')
            ->where('id', $userId)
            ->where('tenant_id', $tenantId)
            ->first(['first_name', 'last_name', 'date_of_birth', 'preferred_language']);

        $key = $user ? self::refusalKey($user, $details) : 'user_not_found';

        return $key === null
            ? null
            : LocaleContext::withLocale($user, fn () => __("api_controllers_2.identity.{$key}"));
    }

    private static function refusalKey(object $user, array $details): ?string
    {
        $firstName = self::normalize($details['verified_first_name'] ?? null);
        $lastName = self::normalize($details['verified_last_name'] ?? null);
        $dateOfBirth = self::date($details['verified_dob'] ?? null);

        // A missing detail is never treated as a match
        if ($firstName === '' || $lastName === '' || $dateOfBirth === '') {
            return 'document_unreadable';
        }
        if (! MinimumAge::isMetBy($dateOfBirth)) {
            return 'must_be_18';
        }

        $matches = $firstName === self::normalize($user->first_name)
            && $lastName === self::normalize($user->last_name)
            && (empty($user->date_of_birth) || $dateOfBirth === $user->date_of_birth);

        return $matches ? null : 'document_mismatch';
    }

    private static function normalize(?string $name): string
    {
        return mb_strtolower(trim((string) $name));
    }

    /** Stripe returns { year, month, day }. */
    private static function date(mixed $value): string
    {
        return is_array($value)
            ? sprintf('%04d-%02d-%02d', $value['year'] ?? 0, $value['month'] ?? 0, $value['day'] ?? 0)
            : (string) $value;
    }
}
