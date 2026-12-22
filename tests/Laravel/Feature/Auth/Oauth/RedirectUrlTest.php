<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Feature\Auth\Oauth;

use App\Services\Auth\SocialAuthService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\Laravel\TestCase;

/**
 * SOC13 — `GET /v2/auth/oauth/{provider}/redirect`
 *
 * The endpoint must always return a verifiable state token even when Socialite
 * isn't installed (in which case it returns a 503 with a useful error). When
 * Socialite IS installed, it builds a real provider URL.
 */
class RedirectUrlTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * OAuth is behind a global kill switch (env OAUTH_ENABLED, default off).
     */
    private function withOauthSwitch(bool $enabled, callable $fn): void
    {
        $value = $enabled ? 'true' : 'false';
        $previous = getenv('OAUTH_ENABLED');
        putenv('OAUTH_ENABLED=' . $value);
        $_ENV['OAUTH_ENABLED'] = $_SERVER['OAUTH_ENABLED'] = $value;

        try {
            $fn();
        } finally {
            if ($previous === false) {
                putenv('OAUTH_ENABLED');
                unset($_ENV['OAUTH_ENABLED'], $_SERVER['OAUTH_ENABLED']);
            } else {
                putenv('OAUTH_ENABLED=' . $previous);
                $_ENV['OAUTH_ENABLED'] = $_SERVER['OAUTH_ENABLED'] = $previous;
            }
        }
    }

    public function test_redirect_returns_signed_state_token(): void
    {
        $this->withOauthSwitch(true, fn () => $this->assertSignedStateToken());
    }

    public function test_redirect_is_refused_while_oauth_kill_switch_is_off(): void
    {
        $this->expectException(\RuntimeException::class);

        $this->withOauthSwitch(false, function () {
            app(SocialAuthService::class)->redirectUrl('google', $this->testTenantId, 'login');
        });
    }

    private function assertSignedStateToken(): void
    {
        $service = app(SocialAuthService::class);
        $result = $service->redirectUrl('google', $this->testTenantId, 'login');

        $this->assertArrayHasKey('state', $result);
        $this->assertNotEmpty($result['state']);
        $this->assertStringContainsString('.', $result['state']); // body.signature
    }

    public function test_redirect_endpoint_responds(): void
    {
        $response = $this->apiGet('/v2/auth/oauth/google/redirect');
        // Either 200 (Socialite installed + valid keys) or 503 (Socialite missing)
        // or 400 (no provider keys configured) — all acceptable in CI.
        $this->assertContains($response->status(), [200, 400, 503]);
    }

    public function test_redirect_rejects_unknown_provider(): void
    {
        $response = $this->apiGet('/v2/auth/oauth/twitter/redirect');
        // Route constraint blocks unsupported providers with 404
        $this->assertSame(404, $response->status());
    }
}
