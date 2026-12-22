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
 * Feature tests for HelpController — FAQs and feedback.
 */
class HelpControllerTest extends TestCase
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
    //  GET /v2/help/faqs
    // ------------------------------------------------------------------

    public function test_get_faqs_returns_data(): void
    {
        $this->authenticatedUser();

        $response = $this->apiGet('/v2/help/faqs');

        $response->assertStatus(200);
    }

    // ------------------------------------------------------------------
    //  POST /help/feedback
    // ------------------------------------------------------------------

    public function test_feedback_requires_auth(): void
    {
        $response = $this->apiPost('/help/feedback', [
            'message' => 'Great platform!',
            'rating' => 5,
        ]);

        $response->assertStatus(401);
    }

    public function test_feedback_accepts_submission(): void
    {
        $this->authenticatedUser();

        // Feedback is per help article ("was this helpful?"), keyed by article_slug
        $slug = 'feedback-test-' . uniqid();
        DB::table('help_articles')->insert([
            'tenant_id' => $this->testTenantId,
            'title' => 'Feedback test article',
            'slug' => $slug,
            'content' => 'Body',
            'module_tag' => 'core',
            'is_public' => 1,
        ]);

        $response = $this->apiPost('/help/feedback', [
            'article_slug' => $slug,
            'helpful' => true,
        ]);

        $this->assertContains($response->getStatusCode(), [200, 201]);
    }

    public function test_feedback_cannot_target_another_tenants_article(): void
    {
        $this->authenticatedUser();

        $slug = 'foreign-article-' . uniqid();
        DB::table('help_articles')->insert([
            'tenant_id' => 999,
            'title' => 'Other tenant article',
            'slug' => $slug,
            'content' => 'Body',
            'module_tag' => 'core',
            'is_public' => 1,
        ]);

        $response = $this->apiPost('/help/feedback', [
            'article_slug' => $slug,
            'helpful' => true,
        ]);

        $response->assertStatus(404);
    }
}
