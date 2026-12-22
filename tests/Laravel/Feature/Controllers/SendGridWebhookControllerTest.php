<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Feature\Controllers;

use Tests\Laravel\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

/**
 * Feature tests for SendGridWebhookController — SendGrid event webhooks (public).
 */
class SendGridWebhookControllerTest extends TestCase
{
    use DatabaseTransactions;

    // ------------------------------------------------------------------
    //  POST /webhooks/sendgrid/events (PUBLIC — no auth)
    // ------------------------------------------------------------------

    public function test_events_webhook_is_public(): void
    {
        $response = $this->apiPost('/webhooks/sendgrid/events', [
            [
                'email' => 'test@example.com',
                'event' => 'delivered',
                'timestamp' => time(),
            ],
        ]);

        // Should NOT return 401 — this is a public webhook
        $this->assertNotEquals(401, $response->getStatusCode());
    }

    public function test_events_webhook_rejects_unsigned_payload_when_key_configured(): void
    {
        [, $publicKeyPem] = $this->generateSigningKeyPair();
        $this->setVerificationKey($publicKeyPem);

        try {
            $response = $this->apiPost('/webhooks/sendgrid/events', [
                ['email' => 'user@example.com', 'event' => 'open', 'timestamp' => time()],
            ]);
        } finally {
            $this->setVerificationKey(null);
        }

        $response->assertStatus(401);
    }

    public function test_events_webhook_accepts_signed_payload(): void
    {
        // The endpoint only accepts ECDSA-signed requests (SendGrid's official
        // method), so sign the payload with a throwaway key pair.
        [$privateKey, $publicKeyPem] = $this->generateSigningKeyPair();
        $this->setVerificationKey($publicKeyPem);

        $payload = json_encode([[
            'email' => 'user@example.com',
            'event' => 'open',
            'timestamp' => time(),
            'sg_message_id' => 'abc123',
        ]]);
        $timestamp = (string) time();
        openssl_sign($timestamp . $payload, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        try {
            $response = $this->call('POST', '/api/webhooks/sendgrid/events', [], [], [], [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_ACCEPT' => 'application/json',
                'HTTP_X_TENANT_ID' => (string) $this->testTenantId,
                'HTTP_X_TWILIO_EMAIL_EVENT_WEBHOOK_SIGNATURE' => base64_encode($signature),
                'HTTP_X_TWILIO_EMAIL_EVENT_WEBHOOK_TIMESTAMP' => $timestamp,
            ], $payload);
        } finally {
            $this->setVerificationKey(null);
        }

        $this->assertContains($response->getStatusCode(), [200, 204]);
    }

    /** @return array{0: \OpenSSLAsymmetricKey, 1: string} */
    private function generateSigningKeyPair(): array
    {
        $key = openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_EC, 'curve_name' => 'prime256v1']);
        $publicKeyPem = openssl_pkey_get_details($key)['key'];

        return [$key, $publicKeyPem];
    }

    private function setVerificationKey(?string $pem): void
    {
        $name = 'SENDGRID_WEBHOOK_VERIFICATION_KEY';
        if ($pem === null) {
            putenv($name);
            unset($_ENV[$name], $_SERVER[$name]);
            return;
        }
        putenv($name . '=' . $pem);
        $_ENV[$name] = $pem;
        $_SERVER[$name] = $pem;
    }
}
