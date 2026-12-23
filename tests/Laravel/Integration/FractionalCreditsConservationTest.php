<?php
// Copyright © 2024–2026 Jasper Ford and anubisland contributors
// SPDX-License-Identifier: AGPL-3.0-or-later
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Integration;

use App\Core\TenantContext;
use App\Models\User;
use App\Http\Controllers\Api\FederationCreditCommonsController;
use App\Services\CommunityFundService;
use App\Services\CreditDonationService;
use App\Services\GroupExchangeService;
use App\Services\JobOfferService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\Laravel\TestCase;

/**
 * docs/PLAN.md 3.6: moving fractional hours must never create or destroy credits.
 */
class FractionalCreditsConservationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        TenantContext::setById($this->testTenantId);
    }

    private function member(float $balance): int
    {
        return (int) User::factory()->forTenant($this->testTenantId)
            ->create(['balance' => $balance, 'status' => 'active', 'is_approved' => true])->id;
    }

    private function balance(int $id): string
    {
        return (string) DB::table('users')->where('id', $id)->value('balance');
    }

    /** @param array<int, array{0:int,1:string,2:float,3?:float}> $participants [user, role, hours, weight] */
    private function exchange(string $split, float $total, array $participants): int
    {
        $id = (int) DB::table('group_exchanges')->insertGetId([
            'tenant_id' => $this->testTenantId, 'title' => 'Fractional', 'organizer_id' => $participants[0][0],
            'split_type' => $split, 'total_hours' => $total, 'status' => 'pending_confirmation',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach ($participants as $p) {
            DB::table('group_exchange_participants')->insert([
                'group_exchange_id' => $id, 'user_id' => $p[0], 'role' => $p[1],
                'hours' => $p[2], 'weight' => $p[3] ?? 1.0, 'confirmed' => 1,
            ]);
        }

        return $id;
    }

    public function test_equal_split_that_does_not_divide_evenly_conserves_credits(): void
    {
        $providers = [$this->member(0), $this->member(0), $this->member(0)];
        $receiver = $this->member(10);
        $id = $this->exchange('equal', 10, [
            [$providers[0], 'provider', 0], [$providers[1], 'provider', 0], [$providers[2], 'provider', 0],
            [$receiver, 'receiver', 0],
        ]);

        $result = app(GroupExchangeService::class)->complete($id);

        $this->assertTrue($result['success'], $result['error'] ?? '');
        $this->assertSame(['3.34', '3.33', '3.33'], array_map(fn ($p) => $this->balance($p), $providers));
        $this->assertSame('0.00', $this->balance($receiver));
    }

    public function test_weighted_split_conserves_credits(): void
    {
        [$a, $b, $receiver] = [$this->member(0), $this->member(0), $this->member(5)];
        $id = $this->exchange('weighted', 2.5, [[$a, 'provider', 0, 1.0], [$b, 'provider', 0, 2.0], [$receiver, 'receiver', 0, 1.0]]);

        $this->assertTrue(app(GroupExchangeService::class)->complete($id)['success']);
        $this->assertSame(250, (int) round(((float) $this->balance($a) + (float) $this->balance($b)) * 100));
        $this->assertSame('2.50', $this->balance($receiver));
    }

    public function test_unbalanced_custom_split_cannot_mint_credits(): void
    {
        [$provider, $receiver] = [$this->member(0), $this->member(100)];
        $id = $this->exchange('custom', 100, [[$provider, 'provider', 100], [$receiver, 'receiver', 0.5]]);

        $this->assertFalse(app(GroupExchangeService::class)->complete($id)['success']);
        $this->assertSame('0.00', $this->balance($provider));
        $this->assertSame('100.00', $this->balance($receiver));
    }

    public function test_receiver_without_enough_balance_cannot_fund_an_exchange(): void
    {
        [$provider, $receiver] = [$this->member(0), $this->member(1)];
        $id = $this->exchange('custom', 1.5, [[$provider, 'provider', 1.5], [$receiver, 'receiver', 1.5]]);

        $this->assertFalse(app(GroupExchangeService::class)->complete($id)['success']);
        $this->assertSame('0.00', $this->balance($provider));
        $this->assertSame('1.00', $this->balance($receiver));
    }

    public function test_completing_twice_pays_out_once(): void
    {
        [$provider, $receiver] = [$this->member(0), $this->member(10)];
        $id = $this->exchange('custom', 1.5, [[$provider, 'provider', 1.5], [$receiver, 'receiver', 1.5]]);
        $service = app(GroupExchangeService::class);

        $this->assertTrue($service->complete($id)['success']);
        $this->assertFalse($service->complete($id)['success']);
        $this->assertSame('1.50', $this->balance($provider));
        $this->assertSame('8.50', $this->balance($receiver));
    }

    public function test_donation_below_one_hundredth_creates_nothing(): void
    {
        // Unrounded, 10 - 0.005 stores 10.00 while 5 + 0.005 stores 5.01.
        [$donor, $recipient] = [$this->member(10), $this->member(5)];

        app(CreditDonationService::class)->donate($this->testTenantId, $donor, $recipient, 0.005);

        $this->assertSame(1500, (int) round(((float) $this->balance($donor) + (float) $this->balance($recipient)) * 100));
    }

    public function test_wallet_history_explains_every_group_exchange_balance_change(): void
    {
        [$organizer, $provider, $a, $b] = [$this->member(0), $this->member(0), $this->member(5), $this->member(5)];
        $id = $this->exchange('custom', 3, [[$provider, 'provider', 3], [$a, 'receiver', 1.25], [$b, 'receiver', 1.75]]);
        DB::table('group_exchanges')->where('id', $id)->update(['organizer_id' => $organizer]);

        $result = app(GroupExchangeService::class)->complete($id);

        $rows = DB::table('transactions')->whereIn('id', $result['transaction_ids'])->orderBy('id')
            ->get(['sender_id', 'receiver_id', 'amount'])->map(fn ($r) => array_values((array) $r))->all();
        $this->assertEquals([[$a, $provider, '1.25'], [$b, $provider, '1.75']], $rows);
    }

    public function test_changing_the_hours_requires_everyone_to_confirm_again(): void
    {
        [$provider, $receiver] = [$this->member(0), $this->member(100)];
        $id = $this->exchange('equal', 1, [[$provider, 'provider', 0], [$receiver, 'receiver', 0]]);
        $service = app(GroupExchangeService::class);

        $this->assertTrue($service->update($id, ['total_hours' => 100]));

        $this->assertFalse($service->complete($id)['success']);
        $this->assertSame('100.00', $this->balance($receiver));
    }

    public function test_group_exchange_runs_from_draft_to_completed_through_the_api(): void
    {
        [$organizer, $receiver, $stranger] = [$this->member(0), $this->member(4), $this->member(0)];
        $as = fn (int $id) => Sanctum::actingAs(User::withoutGlobalScopes()->find($id), ['*']);
        $as($organizer);
        $id = $this->apiPost('/v2/group-exchanges', [
            'title' => 'Garden', 'total_hours' => 1.5, 'split_type' => 'equal', 'status' => 'completed',
            'participants' => [['user_id' => $organizer, 'role' => 'provider'], ['user_id' => $receiver, 'role' => 'receiver']],
        ])->assertStatus(201)->assertJsonPath('data.status', 'draft')->json('data.id');

        $this->apiPut("/v2/group-exchanges/{$id}", ['status' => 'pending_confirmation'])
            ->assertOk()->assertJsonPath('data.status', 'pending_confirmation');
        $this->apiPost("/v2/group-exchanges/{$id}/confirm")->assertOk();

        $as($stranger);
        $this->apiDelete("/v2/group-exchanges/{$id}/participants/{$receiver}")->assertStatus(403);
        $this->apiPost("/v2/group-exchanges/{$id}/participants", ['user_id' => $stranger, 'role' => 'provider'])->assertStatus(403);

        $as($receiver);
        $this->apiPost("/v2/group-exchanges/{$id}/confirm")->assertOk();
        $as($organizer);
        $this->apiPost("/v2/group-exchanges/{$id}/complete")->assertOk();
        $this->assertSame(['1.50', '2.50'], [$this->balance($organizer), $this->balance($receiver)]);
        $this->apiDelete("/v2/group-exchanges/{$id}")->assertStatus(400);
    }

    public function test_members_of_another_community_cannot_be_added(): void
    {
        $id = $this->exchange('equal', 1, [[$this->member(0), 'provider', 0]]);
        $outsider = (int) User::factory()->forTenant(999)->create()->id;

        $this->assertFalse(app(GroupExchangeService::class)->addParticipant($id, $outsider, 'receiver'));
    }

    public function test_community_fund_moves_fractional_hours_both_ways(): void
    {
        [$admin, $donor, $recipient] = [$this->member(0), $this->member(5), $this->member(0)];
        $start = (float) (new CommunityFundService())->getBalance()['balance'];

        $this->assertTrue(CommunityFundService::adminDeposit($admin, 2.25)['success']);
        $this->assertTrue(CommunityFundService::receiveDonation($donor, 1.5)['success']);
        $this->assertTrue(CommunityFundService::adminWithdraw($admin, $recipient, 0.75)['success']);
        $this->assertFalse(CommunityFundService::adminWithdraw($admin, 999999999, 0.75)['success']);

        $this->assertSame(['3.50', '0.75'], [$this->balance($donor), $this->balance($recipient)]);
        $this->assertEqualsWithDelta($start + 3.0, (float) (new CommunityFundService())->getBalance()['balance'], 0.001);
        $this->assertSame('community_fund', DB::table('transactions')->where('receiver_id', $recipient)->value('transaction_type'));
    }

    public function test_job_poster_pays_the_candidate_and_cannot_pay_what_they_lack(): void
    {
        [$poster, $candidate] = [$this->member(3), $this->member(0)];

        $this->assertFalse(JobOfferService::accept($this->jobOffer($poster, $candidate, 5), $candidate));
        $this->assertSame(['3.00', '0.00'], [$this->balance($poster), $this->balance($candidate)]);

        $offer = $this->jobOffer($poster, $candidate, 2.5);
        $this->assertTrue(JobOfferService::accept($offer, $candidate));
        $this->assertFalse(JobOfferService::accept($offer, $candidate));
        $this->assertSame(['0.50', '2.50'], [$this->balance($poster), $this->balance($candidate)]);
    }

    private function jobOffer(int $poster, int $candidate, float $credits): int
    {
        $base = ['tenant_id' => $this->testTenantId, 'created_at' => now()];
        $vacancy = DB::table('job_vacancies')->insertGetId($base + [
            'user_id' => $poster, 'title' => 'Job', 'description' => 'Job', 'type' => 'timebank', 'time_credits' => $credits, 'status' => 'open',
        ]);
        $application = DB::table('job_vacancy_applications')->insertGetId($base + ['vacancy_id' => $vacancy, 'user_id' => $candidate, 'status' => 'pending']);

        return (int) DB::table('job_offers')->insertGetId($base + ['vacancy_id' => $vacancy, 'application_id' => $application, 'status' => 'pending']);
    }

    public function test_credit_commons_completion_and_erase_conserve_credits(): void
    {
        [$payer, $payee] = [$this->member(10), $this->member(0)];
        $controller = app(FederationCreditCommonsController::class);
        $json = fn (array $body) => Request::create('/', 'POST', [], [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($body));
        $this->assertSame(403, $controller->createTransaction($json([]))->status(), 'writes are off by default');
        config(['credit_commons.writes_enabled' => true]);
        $uuid = $controller->proposeTransaction($json(['payer' => (string) $payer, 'payee' => (string) $payee, 'quant' => 2.505]))
            ->getData(true)['data']['uuid'];

        $this->assertSame(400, $controller->transitionTransaction($json([]), $uuid, 'C')->status(), 'payer has not joined federation');
        $this->assertSame('10.00', $this->balance($payer));

        DB::table('federation_user_settings')->updateOrInsert(['user_id' => $payer], ['federation_optin' => 1, 'transactions_enabled_federated' => 1]);
        $this->assertLessThan(300, $controller->transitionTransaction($json([]), $uuid, 'C')->status());
        $this->assertSame(400, $controller->validateTransaction($json([]), $uuid)->status());
        $this->assertSame(['7.49', '2.51'], [$this->balance($payer), $this->balance($payee)]);

        $this->assertLessThan(300, $controller->transitionTransaction($json([]), $uuid, 'E')->status());
        $this->assertSame(['10.00', '0.00'], [$this->balance($payer), $this->balance($payee)]);
    }
}
