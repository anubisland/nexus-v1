<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

return [
    /*
     * Lets Credit Commons partners create and settle transactions. Deliberately not an
     * environment variable: turning it on is unsafe until members approve each payment
     * and entries belong to the partner that created them.
     */
    'writes_enabled' => false,
];
