<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace App\Exceptions;

/** Someone without an account used social login; accounts are only created from the sign-up page. */
class SignUpRequiredException extends \RuntimeException
{
}
