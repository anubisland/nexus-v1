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

/**
 * Feature tests for MatchPreferencesController — user match preferences.
 */
class MatchPreferencesControllerTest extends TestCase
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
    //  GET /v2/users/me/match-preferences
    // ------------------------------------------------------------------

    public function test_show_requires_auth(): void
    {
        $response = $this->apiGet('/v2/users/me/match-preferences');

        $response->assertStatus(401);
    }

    public function test_show_returns_data(): void
    {
        $this->authenticatedUser();

        $response = $this->apiGet('/v2/users/me/match-preferences');

        $response->assertStatus(200);
    }

    // ------------------------------------------------------------------
    //  PUT /v2/users/me/match-preferences
    // ------------------------------------------------------------------

    public function test_update_requires_auth(): void
    {
        $response = $this->apiPut('/v2/users/me/match-preferences', [
            'max_distance' => 10,
        ]);

        $response->assertStatus(401);
    }

    public function test_update_saves_preferences(): void
    {
        $this->authenticatedUser();

        $response = $this->apiPut('/v2/users/me/match-preferences', [
            'max_distance' => 10,
            'preferred_days' => ['monday', 'wednesday'],
        ]);

        $this->assertContains($response->getStatusCode(), [200, 204]);
    }

    public function test_update_persists_tenant_scoped_row_and_reads_it_back(): void
    {
        $user = $this->authenticatedUser();

        $response = $this->apiPut('/v2/users/me/match-preferences', [
            'notification_frequency' => 'weekly',
            'notify_hot_matches' => false,
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('data.notification_frequency', 'weekly');
        $response->assertJsonPath('data.notify_hot_matches', false);

        $row = \Illuminate\Support\Facades\DB::table('match_preferences')
            ->where('user_id', $user->id)
            ->first();
        $this->assertNotNull($row);
        $this->assertSame($this->testTenantId, (int) $row->tenant_id);
    }

    public function test_categories_round_trip_through_json_column(): void
    {
        $user = $this->authenticatedUser();

        $this->assertTrue(\App\Services\MatchingService::savePreferences($user->id, ['categories' => ['3', 7]]));

        $prefs = \App\Services\MatchingService::getPreferences($user->id);
        $this->assertSame([3, 7], $prefs['categories']);
    }
}
