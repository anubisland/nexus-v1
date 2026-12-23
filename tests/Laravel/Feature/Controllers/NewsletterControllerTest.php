<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Feature\Controllers;

use Tests\Laravel\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Feature tests for NewsletterController — newsletter unsubscribe.
 */
class NewsletterControllerTest extends TestCase
{
    use DatabaseTransactions;

    private function authenticatedUser(): User
    {
        $user = User::factory()->forTenant($this->testTenantId)->create([
            'status' => 'active',
            'is_approved' => true,
        ]);

        Sanctum::actingAs($user, ['*']);

        return $user;
    }

    // ------------------------------------------------------------------
    //  POST /v2/newsletter/unsubscribe
    // ------------------------------------------------------------------

    public function test_unsubscribe_works(): void
    {
        $user = $this->authenticatedUser();

        // Unsubscribing is token-based (the link in the newsletter email), not by email address
        $token = bin2hex(random_bytes(16));
        DB::table('newsletter_subscribers')->insert([
            'tenant_id' => $this->testTenantId,
            'email' => $user->email,
            'user_id' => $user->id,
            'status' => 'active',
            'unsubscribe_token' => $token,
        ]);

        $response = $this->apiPost('/v2/newsletter/unsubscribe', [
            'token' => $token,
        ]);

        $this->assertContains($response->getStatusCode(), [200, 204], $response->getContent());
        $this->assertSame(
            'unsubscribed',
            DB::table('newsletter_subscribers')->where('unsubscribe_token', $token)->value('status')
        );
    }

    public function test_one_click_unsubscribe_from_a_mail_provider_works(): void
    {
        $token = bin2hex(random_bytes(16));
        DB::table('newsletter_subscribers')->insert([
            'tenant_id' => $this->testTenantId,
            'email' => 'one-click@example.org',
            'status' => 'active',
            'unsubscribe_token' => $token,
        ]);

        $this->post("/api/v2/newsletter/unsubscribe?tenant={$this->testTenantId}&token={$token}", ['List-Unsubscribe' => 'One-Click'])
            ->assertOk();
        $this->assertSame('unsubscribed', DB::table('newsletter_subscribers')->where('unsubscribe_token', $token)->value('status'));
    }

    public function test_unsubscribe_requires_token(): void
    {
        $user = $this->authenticatedUser();

        $response = $this->apiPost('/v2/newsletter/unsubscribe', [
            'email' => $user->email,
        ]);

        $response->assertStatus(400);
    }

    public function test_unsubscribe_token_from_another_tenant_is_rejected(): void
    {
        $token = bin2hex(random_bytes(16));
        DB::table('newsletter_subscribers')->insert([
            'tenant_id' => 999,
            'email' => 'foreign-' . uniqid() . '@example.com',
            'status' => 'active',
            'unsubscribe_token' => $token,
        ]);

        $response = $this->apiPost('/v2/newsletter/unsubscribe', [
            'token' => $token,
        ]);

        $response->assertStatus(404);
        $this->assertSame(
            'active',
            DB::table('newsletter_subscribers')->where('unsubscribe_token', $token)->value('status')
        );
    }
}
