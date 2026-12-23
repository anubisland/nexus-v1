<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace App\Exceptions;

/** The paying member does not have enough hours; the surrounding transaction rolls back. */
class InsufficientBalanceException extends \RuntimeException
{
}
