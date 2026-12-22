<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace App\Services;

use App\Models\Poll;
use Illuminate\Support\Facades\DB;

/**
 * PollRankingService — Eloquent-based service for ranked-choice voting.
 *
 * Replaces the legacy DI wrapper that delegated to
 */
class PollRankingService
{
    /**
     * Submit ranked-choice votes for a poll.
     */
    public function submitRanking(int $pollId, int $userId, array $rankings): bool
    {
        // Validates tenant ownership via HasTenantScope global scope
        $poll = Poll::findOrFail($pollId);

        // Only open ranked-choice polls accept ballots.
        if (($poll->poll_type ?? 'standard') !== 'ranked') {
            throw new \DomainException('POLL_NOT_RANKED');
        }
        $closed = !$poll->is_active
            || (!empty($poll->end_date) && strtotime((string) $poll->end_date) <= time());
        if ($closed) {
            throw new \DomainException('POLL_CLOSED');
        }

        $exists = DB::table('poll_rankings')
            ->where('poll_id', $pollId)
            ->where('tenant_id', $poll->tenant_id)
            ->where('user_id', $userId)
            ->exists();

        if ($exists) {
            return false;
        }

        // Every ranked option must belong to this poll.
        $optionIds = array_map(fn ($r) => (int) ($r['option_id'] ?? 0), $rankings);
        $validCount = DB::table('poll_options')
            ->where('poll_id', $pollId)
            ->whereIn('id', $optionIds)
            ->count();
        if ($optionIds === [] || $validCount !== count(array_unique($optionIds))) {
            throw new \InvalidArgumentException('Ranking contains options that do not belong to this poll');
        }

        DB::transaction(function () use ($poll, $pollId, $userId, $rankings) {
            foreach ($rankings as $ranking) {
                DB::table('poll_rankings')->insert([
                    'poll_id'    => $pollId,
                    'user_id'    => $userId,
                    'option_id'  => (int) $ranking['option_id'],
                    'rank'       => (int) $ranking['rank'],
                    'tenant_id'  => (int) $poll->tenant_id,
                    'created_at' => now(),
                ]);
            }
        });

        return true;
    }

    /**
     * Calculate IRV results for a ranked poll.
     */
    public function calculateResults(int $pollId): array
    {
        // Validates tenant ownership via HasTenantScope global scope
        $poll = Poll::findOrFail($pollId);

        $rankings = DB::table('poll_rankings')
            ->where('poll_id', $pollId)
            ->where('tenant_id', $poll->tenant_id)
            ->orderBy('user_id')
            ->orderBy('rank')
            ->get()
            ->groupBy('user_id');

        $options = DB::table('poll_options')
            ->where('poll_id', $pollId)
            ->pluck('label', 'id')
            ->all();

        // Simple first-choice tally (simplified IRV)
        $tally = [];
        foreach ($options as $optId => $text) {
            $tally[$optId] = ['option_id' => $optId, 'text' => $text, 'votes' => 0];
        }

        foreach ($rankings as $userRankings) {
            $first = $userRankings->sortBy('rank')->first();
            if ($first && isset($tally[$first->option_id])) {
                $tally[$first->option_id]['votes']++;
            }
        }

        usort($tally, fn ($a, $b) => $b['votes'] <=> $a['votes']);

        return [
            'total_voters' => $rankings->count(),
            'results'      => array_values($tally),
        ];
    }

    /**
     * Get a user's rankings for a poll.
     */
    public function getUserRankings(int $pollId, int $userId): ?array
    {
        // Validates tenant ownership via HasTenantScope global scope
        Poll::findOrFail($pollId);

        $rankings = DB::table('poll_rankings')
            ->where('poll_id', $pollId)
            ->where('user_id', $userId)
            ->orderBy('rank')
            ->get()
            ->all();

        return empty($rankings) ? null : array_map(fn ($r) => (array) $r, $rankings);
    }
}
