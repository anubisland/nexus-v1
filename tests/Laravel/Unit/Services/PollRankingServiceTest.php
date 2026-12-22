<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use Tests\Laravel\TestCase;
use App\Models\User;
use App\Services\PollRankingService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

class PollRankingServiceTest extends TestCase
{
    use DatabaseTransactions;

    private PollRankingService $service;
    private int $pollId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PollRankingService();

        // Every public method first validates tenant ownership with Poll::findOrFail(),
        // which goes through Eloquent's own connection (not the DB facade mocked below),
        // so a real poll row is needed.
        $owner = User::factory()->forTenant($this->testTenantId)->create();
        $this->pollId = (int) DB::table('polls')->insertGetId([
            'tenant_id' => $this->testTenantId,
            'user_id' => $owner->id,
            'question' => 'Ranked test poll?',
            'poll_type' => 'ranked',
            'is_active' => 1,
        ]);
    }

    private function addOption(string $label): int
    {
        return (int) DB::table('poll_options')->insertGetId([
            'poll_id' => $this->pollId,
            'tenant_id' => $this->testTenantId,
            'label' => $label,
        ]);
    }

    public function test_submitRanking_persists_rows_with_tenant_id(): void
    {
        $voter = User::factory()->forTenant($this->testTenantId)->create();
        $a = $this->addOption('A');
        $b = $this->addOption('B');

        $ok = $this->service->submitRanking($this->pollId, $voter->id, [
            ['option_id' => $a, 'rank' => 1],
            ['option_id' => $b, 'rank' => 2],
        ]);

        $this->assertTrue($ok);
        $this->assertSame(2, DB::table('poll_rankings')
            ->where('poll_id', $this->pollId)
            ->where('tenant_id', $this->testTenantId)
            ->where('user_id', $voter->id)
            ->count());
    }

    public function test_submitRanking_returns_false_if_already_voted(): void
    {
        $voter = User::factory()->forTenant($this->testTenantId)->create();
        $a = $this->addOption('A');

        $this->assertTrue($this->service->submitRanking($this->pollId, $voter->id, [['option_id' => $a, 'rank' => 1]]));
        $this->assertFalse($this->service->submitRanking($this->pollId, $voter->id, [['option_id' => $a, 'rank' => 1]]));
    }

    public function test_getUserRankings_returns_null_when_empty(): void
    {
        $this->assertNull($this->service->getUserRankings($this->pollId, 999999));
    }

    public function test_calculateResults_uses_option_labels(): void
    {
        $voter = User::factory()->forTenant($this->testTenantId)->create();
        $a = $this->addOption('Alpha');
        $b = $this->addOption('Beta');
        $this->service->submitRanking($this->pollId, $voter->id, [
            ['option_id' => $b, 'rank' => 1],
            ['option_id' => $a, 'rank' => 2],
        ]);

        $result = $this->service->calculateResults($this->pollId);

        $this->assertSame(1, $result['total_voters']);
        $this->assertSame('Beta', $result['results'][0]['text']);
        $this->assertSame(1, $result['results'][0]['votes']);
    }

    public function test_poll_factory_creates_valid_poll(): void
    {
        $poll = \App\Models\Poll::factory()->forTenant($this->testTenantId)->create();
        $option = \App\Models\PollOption::factory()->create(['poll_id' => $poll->id, 'tenant_id' => $this->testTenantId]);

        $this->assertContains($poll->poll_type, ['standard', 'ranked']);
        $this->assertNotEmpty($option->label);
    }

    public function test_submitRanking_rejects_closed_poll(): void
    {
        $voter = User::factory()->forTenant($this->testTenantId)->create();
        $a = $this->addOption('A');
        DB::table('polls')->where('id', $this->pollId)->update(['end_date' => now()->subDay()]);

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('POLL_CLOSED');
        $this->service->submitRanking($this->pollId, $voter->id, [['option_id' => $a, 'rank' => 1]]);
    }

    public function test_submitRanking_rejects_options_from_another_poll(): void
    {
        $voter = User::factory()->forTenant($this->testTenantId)->create();
        $otherPoll = (int) DB::table('polls')->insertGetId([
            'tenant_id' => $this->testTenantId, 'user_id' => $voter->id,
            'question' => 'Other?', 'poll_type' => 'ranked', 'is_active' => 1,
        ]);
        $foreign = (int) DB::table('poll_options')->insertGetId([
            'poll_id' => $otherPoll, 'tenant_id' => $this->testTenantId, 'label' => 'X',
        ]);

        $this->expectException(\InvalidArgumentException::class);
        $this->service->submitRanking($this->pollId, $voter->id, [['option_id' => $foreign, 'rank' => 1]]);
    }
}
