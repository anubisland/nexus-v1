<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace App\I18n;

use Illuminate\Support\Facades\App;

/**
 * LocaleContext — temporarily switch Laravel's active locale for a block of work.
 *
 * Laravel's `__()` helper resolves translations against `App::getLocale()` at call
 * time. Without this helper, email/notification services that loop over recipients
 * call `__('emails.foo')` in the *caller's* locale, not the recipient's — so every
 * notification goes out in whatever language the sender or cron worker happens to
 * be in, regardless of the recipient's `users.preferred_language`.
 *
 * Usage — wrap the render + send sequence so every nested `__()` call resolves
 * against the recipient's locale:
 *
 *   LocaleContext::withLocale($user->preferred_language, function () use ($user) {
 *       $subject = __('emails.events.update_subject', ['title' => $event->title]);
 *       $body    = EmailTemplateBuilder::make()->greeting($user->first_name)->...->render();
 *       $mailer->send($user->email, $subject, $body);
 *   });
 *
 * The locale is restored in a `finally` block even if the callable throws, so the
 * caller's locale is never leaked.
 *
 * Accepts a string locale code ('ar', 'en'), a User-like object exposing
 * `->preferred_language`, or null (treated as the app default 'en').
 *
 * Nested invocations are safe — each level saves and restores its own snapshot.
 */
final class LocaleContext
{
    private const SUPPORTED_LOCALES = ['ar', 'en'];

    /**
     * Run a callable with the active Laravel locale temporarily switched.
     *
     * @template T
     * @param  string|object|null $locale  Locale code ('en'), a User-like object with
     *                                     `->preferred_language`, or null (no switch).
     * @param  callable(): T      $fn      Work to run under the switched locale.
     * @return T
     */
    public static function withLocale(string|object|null $locale, callable $fn): mixed
    {
        $resolved = self::resolve($locale);

        // Null means "no switch" — caller passed null explicitly, run as-is.
        if ($resolved === null) {
            return $fn();
        }

        $previous = App::getLocale();

        // No-op fast path: already in the target locale.
        if ($resolved === $previous) {
            return $fn();
        }

        App::setLocale($resolved);
        try {
            return $fn();
        } finally {
            App::setLocale($previous);
        }
    }

    /**
     * Resolve the input to a normalised locale string, or null if not resolvable.
     *
     * - string: trimmed; empty strings return null
     * - object with `->preferred_language`: the string value, or null if empty
     * - null: returns null (caller opts out of switching)
     */
    private static function resolve(string|object|null $input): ?string
    {
        if ($input === null) {
            return null;
        }
        // Object path — look for preferred_language property
        $lang = is_string($input) ? $input : ($input->preferred_language ?? null);
        if (!is_string($lang)) {
            return null;
        }
        $trimmed = trim($lang);
        if ($trimmed === '') {
            return null;
        }
        // Users may still hold a locale the platform no longer ships
        // (only ar/en remain) — fall back to the Arabic default.
        return in_array($trimmed, self::SUPPORTED_LOCALES, true) ? $trimmed : 'ar';
    }
}
