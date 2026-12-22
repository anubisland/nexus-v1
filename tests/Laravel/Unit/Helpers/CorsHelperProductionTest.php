<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Helpers;

use App\Helpers\CorsHelper;
use Tests\Laravel\TestCase;

/**
 * Localhost dev origins must never be trusted (with credentials) in production.
 */
class CorsHelperProductionTest extends TestCase
{
    private string|false $prevEnv;
    private string|false $prevOrigins;

    protected function setUp(): void
    {
        parent::setUp();
        $this->prevEnv = getenv('APP_ENV');
        $this->prevOrigins = getenv('CORS_ALLOWED_ORIGINS');
    }

    protected function tearDown(): void
    {
        $this->prevEnv === false ? putenv('APP_ENV') : putenv('APP_ENV=' . $this->prevEnv);
        $this->prevOrigins === false ? putenv('CORS_ALLOWED_ORIGINS') : putenv('CORS_ALLOWED_ORIGINS=' . $this->prevOrigins);
        $this->resetCache();
        parent::tearDown();
    }

    private function resetCache(): void
    {
        $prop = new \ReflectionProperty(CorsHelper::class, 'allowedOrigins');
        $prop->setValue(null, null);
    }

    public function test_production_excludes_localhost_and_uses_configured_origins(): void
    {
        putenv('APP_ENV=production');
        putenv('CORS_ALLOWED_ORIGINS=https://app.elwazir.org');
        $this->resetCache();

        $origins = CorsHelper::getAllowedOrigins();

        $this->assertNotContains('http://localhost:5173', $origins);
        $this->assertContains('https://app.elwazir.org', $origins);
    }

    public function test_non_production_keeps_localhost_for_development(): void
    {
        putenv('APP_ENV=development');
        putenv('CORS_ALLOWED_ORIGINS');
        $this->resetCache();

        $this->assertContains('http://localhost:5173', CorsHelper::getAllowedOrigins());
    }
}
