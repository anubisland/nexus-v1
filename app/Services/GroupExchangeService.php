<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace App\Services;

use App\Core\TenantContext;
use App\Services\SafeguardingTriggerService;
use App\Services\VettingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * GroupExchangeService — Native Laravel implementation for group time exchanges.
 *
 * Manages multi-participant time credit exchanges with equal, custom, or weighted splits.
 * Tables: group_exchanges, group_exchange_participants
 */
class GroupExchangeService
{
    private const SPLIT_TYPES = ['equal', 'custom', 'weighted'];

    public function __construct()
    {
    }

    /**
     * Create a new group exchange.
     */
    public function create(int $organizerId, array $data): ?int
    {
        $tenantId = TenantContext::getId();

        $id = DB::table('group_exchanges')->insertGetId([
            'tenant_id'    => $tenantId,
            'title'        => trim($data['title'] ?? ''),
            'description'  => trim($data['description'] ?? '') ?: null,
            'organizer_id' => $organizerId,
            'listing_id'   => $data['listing_id'] ?? null,
            'status'       => 'draft',
            'split_type'   => in_array($data['split_type'] ?? '', self::SPLIT_TYPES, true) ? $data['split_type'] : 'equal',
            'total_hours'  => round((float) ($data['total_hours'] ?? 0), 2),
            'broker_id'    => $data['broker_id'] ?? null,
            'broker_notes' => $data['broker_notes'] ?? null,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return (int) $id;
    }

    /**
     * Get a single exchange by ID with its participants.
     */
    public function get(int $id): ?array
    {
        $tenantId = TenantContext::getId();

        $exchange = DB::table('group_exchanges')
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->first();

        if (! $exchange) {
            return null;
        }

        $participants = DB::table('group_exchange_participants as p')
            ->join('users as u', 'p.user_id', '=', 'u.id')
            ->where('p.group_exchange_id', $id)
            ->where('u.tenant_id', $tenantId)
            ->select([
                'p.id as participant_id',
                'p.user_id',
                'p.role',
                'p.hours',
                'p.weight',
                'p.confirmed',
                'p.confirmed_at',
                'p.notes',
                'p.created_at',
                'u.first_name',
                'u.last_name',
                'u.avatar_url',
            ])
            ->get();

        $participantList = $participants->map(fn ($p) => [
            'id'           => (int) $p->participant_id,
            'user_id'      => (int) $p->user_id,
            'name'         => trim(($p->first_name ?? '') . ' ' . ($p->last_name ?? '')),
            'avatar_url'   => $p->avatar_url,
            'role'         => $p->role,
            'hours'        => (float) $p->hours,
            'weight'       => (float) $p->weight,
            'confirmed'    => (bool) $p->confirmed,
            'confirmed_at' => $p->confirmed_at,
            'notes'        => $p->notes,
        ])->all();

        return [
            'id'            => (int) $exchange->id,
            'tenant_id'     => (int) $exchange->tenant_id,
            'title'         => $exchange->title,
            'description'   => $exchange->description,
            'organizer_id'  => (int) $exchange->organizer_id,
            'listing_id'    => $exchange->listing_id ? (int) $exchange->listing_id : null,
            'status'        => $exchange->status,
            'split_type'    => $exchange->split_type,
            'total_hours'   => (float) $exchange->total_hours,
            'broker_id'     => $exchange->broker_id ? (int) $exchange->broker_id : null,
            'broker_notes'  => $exchange->broker_notes,
            'completed_at'  => $exchange->completed_at,
            'created_at'    => $exchange->created_at,
            'updated_at'    => $exchange->updated_at,
            'participants'  => $participantList,
        ];
    }

    /**
     * List exchanges for a user (as organizer or participant).
     *
     * @return array{items: array, has_more: bool}
     */
    public function listForUser(int $userId, array $filters = []): array
    {
        $tenantId = TenantContext::getId();
        $limit = min((int) ($filters['limit'] ?? 20), 100);
        $offset = (int) ($filters['offset'] ?? 0);

        $query = DB::table('group_exchanges as e')
            ->where('e.tenant_id', $tenantId)
            ->where(function ($q) use ($userId) {
                $q->where('e.organizer_id', $userId)
                  ->orWhereExists(function ($sub) use ($userId) {
                      $sub->select(DB::raw(1))
                          ->from('group_exchange_participants')
                          ->whereColumn('group_exchange_participants.group_exchange_id', 'e.id')
                          ->where('group_exchange_participants.user_id', $userId);
                  });
            });

        if (! empty($filters['status'])) {
            $query->where('e.status', $filters['status']);
        }

        $query->orderByDesc('e.id');

        $exchanges = $query->offset($offset)->limit($limit + 1)->get();

        $hasMore = $exchanges->count() > $limit;
        if ($hasMore) {
            $exchanges->pop();
        }

        $items = $exchanges->map(fn ($e) => [
            'id'           => (int) $e->id,
            'title'        => $e->title,
            'description'  => $e->description,
            'organizer_id' => (int) $e->organizer_id,
            'status'       => $e->status,
            'split_type'   => $e->split_type,
            'total_hours'  => (float) $e->total_hours,
            'created_at'   => $e->created_at,
            'updated_at'   => $e->updated_at,
        ])->all();

        return [
            'items'    => $items,
            'has_more' => $hasMore,
        ];
    }

    /**
     * Add a participant to an exchange.
     */
    public function addParticipant(int $exchangeId, int $userId, string $role, float $hours = 0, float $weight = 1.0): bool
    {
        if (! in_array($role, ['provider', 'receiver'], true) || $hours < 0 || $weight <= 0) {
            return false;
        }

        // Members of other communities must not be added (get() would expose their names).
        $isMember = DB::table('users')
            ->where('id', $userId)
            ->where('tenant_id', TenantContext::getId())
            ->exists();
        if (! $isMember) {
            return false;
        }

        // Check if already exists
        $exists = DB::table('group_exchange_participants')
            ->where('group_exchange_id', $exchangeId)
            ->where('user_id', $userId)
            ->where('role', $role)
            ->exists();

        if ($exists) {
            return false;
        }

        // Safeguarding: block adding participants who require broker approval
        // (set when a vulnerable person ticks safeguarding checkboxes during onboarding)
        $tenantId = TenantContext::getId();
        $hasSafeguardingRestriction = DB::table('user_messaging_restrictions')
            ->where('tenant_id', $tenantId)
            ->where('user_id', $userId)
            ->where('requires_broker_approval', 1)
            ->where(function ($q) {
                $q->whereNull('monitoring_expires_at')
                  ->orWhere('monitoring_expires_at', '>', now());
            })
            ->exists();

        if ($hasSafeguardingRestriction) {
            Log::info('[GroupExchange] Blocked: participant has safeguarding restrictions', [
                'exchange_id' => $exchangeId,
                'user_id' => $userId,
            ]);
            return false;
        }

        // Vetting gate — bidirectional. If the organizer or the participant has
        // safeguarding preferences requiring vetting types, the other party must
        // hold valid records of all those types. National Vetting Bureau Acts
        // 2012–2016 / DBS / PVG / AccessNI. Sits alongside the existing monitoring
        // gate above.
        try {
            $organizerId = (int) DB::table('group_exchanges')
                ->where('id', $exchangeId)
                ->where('tenant_id', $tenantId)
                ->value('organizer_id');

            if ($organizerId > 0 && $organizerId !== $userId) {
                $participantRequiredTypes = SafeguardingTriggerService::getRequiredVettingTypes($userId, $tenantId);
                $organizerRequiredTypes = SafeguardingTriggerService::getRequiredVettingTypes($organizerId, $tenantId);

                if (!empty($participantRequiredTypes) || !empty($organizerRequiredTypes)) {
                    $vettingService = app(VettingService::class);

                    if (!empty($participantRequiredTypes)
                        && !$vettingService->userHasAllValidVettings($organizerId, $participantRequiredTypes)) {
                        Log::info('[GroupExchange] Blocked: organizer lacks required vetting', [
                            'exchange_id' => $exchangeId,
                            'user_id' => $userId,
                            'organizer_id' => $organizerId,
                            'required_types' => $participantRequiredTypes,
                        ]);
                        return false;
                    }
                    if (!empty($organizerRequiredTypes)
                        && !$vettingService->userHasAllValidVettings($userId, $organizerRequiredTypes)) {
                        Log::info('[GroupExchange] Blocked: participant lacks required vetting', [
                            'exchange_id' => $exchangeId,
                            'user_id' => $userId,
                            'organizer_id' => $organizerId,
                            'required_types' => $organizerRequiredTypes,
                        ]);
                        return false;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Lookup failure is not fatal — the monitoring gate above already ran.
            Log::warning('[GroupExchange] Vetting lookup failed (continuing)', [
                'error' => $e->getMessage(),
                'exchange_id' => $exchangeId,
                'user_id' => $userId,
            ]);
        }

        return DB::transaction(function () use ($exchangeId, $userId, $role, $hours, $weight): bool {
            $exchange = $this->lockExchange($exchangeId);
            if (! $exchange || self::isFinal($exchange)) {
                return false;
            }

            DB::table('group_exchange_participants')->insert([
                'group_exchange_id' => $exchangeId,
                'user_id'           => $userId,
                'role'              => $role,
                'hours'             => round($hours, 2),
                'weight'            => $weight,
                'confirmed'         => 0,
                'created_at'        => now(),
            ]);
            $this->resetConfirmations($exchangeId); // the others' shares changed

            return true;
        });
    }

    /**
     * Remove a participant from an exchange.
     */
    public function removeParticipant(int $exchangeId, int $userId): bool
    {
        return DB::transaction(function () use ($exchangeId, $userId): bool {
            $exchange = $this->lockExchange($exchangeId);
            if (! $exchange || self::isFinal($exchange)) {
                return false;
            }

            $deleted = DB::table('group_exchange_participants')
                ->where('group_exchange_id', $exchangeId)
                ->where('user_id', $userId)
                ->delete();
            if ($deleted > 0) {
                $this->resetConfirmations($exchangeId); // the others' shares changed
            }

            return $deleted > 0;
        });
    }

    /**
     * Calculate the hour split for an exchange based on its split type.
     *
     * @return array<int, array{user_id: int, role: string, hours: float}>
     */
    public function calculateSplit(int $exchangeId): array
    {
        $tenantId = TenantContext::getId();

        $exchange = DB::table('group_exchanges')
            ->where('id', $exchangeId)
            ->where('tenant_id', $tenantId)
            ->first();

        if (! $exchange) {
            return [];
        }

        $participants = DB::table('group_exchange_participants')
            ->where('group_exchange_id', $exchangeId)
            ->get();

        if ($participants->isEmpty()) {
            return [];
        }

        $totalHours = (float) $exchange->total_hours;
        $splitType = $exchange->split_type;

        $result = [];

        if ($splitType === 'custom') {
            // Custom: each participant already has their hours set
            foreach ($participants as $p) {
                $result[] = [
                    'user_id' => (int) $p->user_id,
                    'role'    => $p->role,
                    'hours'   => (float) $p->hours,
                ];
            }
        } elseif ($splitType === 'weighted') {
            // Weighted: distribute total_hours proportionally by weight within each role
            $byRole = $participants->groupBy('role');

            foreach ($byRole as $roleParticipants) {
                $weights = $roleParticipants->map(fn ($p) => (float) $p->weight > 0 ? (float) $p->weight : 1.0)->values()->all();
                $shares = self::splitExactly($totalHours, $weights);

                foreach ($roleParticipants->values() as $i => $p) {
                    $result[] = [
                        'user_id' => (int) $p->user_id,
                        'role'    => $p->role,
                        'hours'   => $shares[$i],
                    ];
                }
            }
        } else {
            // Equal: split total_hours equally within each role
            $byRole = $participants->groupBy('role');

            foreach ($byRole as $roleParticipants) {
                $shares = self::splitExactly($totalHours, array_fill(0, $roleParticipants->count(), 1.0));

                foreach ($roleParticipants->values() as $i => $p) {
                    $result[] = [
                        'user_id' => (int) $p->user_id,
                        'role'    => $p->role,
                        'hours'   => $shares[$i],
                    ];
                }
            }
        }

        return $result;
    }

    /**
     * Split hours by weight so the shares always add up to exactly $total.
     *
     * Rounding each share on its own loses or creates credits (10h / 3 = 3 x 3.33),
     * so work in hundredths and hand the leftover ones to the first participants.
     *
     * @param  float[] $weights
     * @return float[]
     */
    private static function splitExactly(float $total, array $weights): array
    {
        $cents = (int) round($total * 100);
        $sum = array_sum($weights);
        $shares = array_map(fn ($w) => (int) floor($cents * $w / $sum), $weights);

        $left = $cents - array_sum($shares);
        for ($i = 0; $i < $left; $i++) {
            $shares[$i % count($shares)]++;
        }

        return array_map(fn ($c) => $c / 100, $shares);
    }

    /**
     * Update an exchange's fields.
     */
    public function update(int $id, array $data): bool
    {
        $tenantId = TenantContext::getId();

        $allowed = ['title', 'description', 'split_type', 'total_hours', 'broker_id', 'broker_notes', 'listing_id'];
        $updates = collect($data)->only($allowed)->filter(fn ($v) => $v !== null)->all();

        // The organizer can open the exchange for confirmation; payout and cancellation
        // have their own endpoints.
        $start = ($data['status'] ?? null) === 'pending_confirmation';

        if (empty($updates) && ! $start) {
            return true;
        }
        if (isset($updates['total_hours'])) {
            $updates['total_hours'] = round((float) $updates['total_hours'], 2);
            if ($updates['total_hours'] <= 0) {
                return false;
            }
        }
        if (isset($updates['split_type']) && ! in_array($updates['split_type'], self::SPLIT_TYPES, true)) {
            return false;
        }

        return DB::transaction(function () use ($id, $tenantId, $updates, $start): bool {
            $exchange = $this->lockExchange($id);
            if (! $exchange || self::isFinal($exchange)) {
                return false;
            }
            if ($start) {
                if (in_array($exchange->status, ['draft', 'pending_participants'], true)) {
                    $updates['status'] = 'pending_confirmation';
                } elseif ($exchange->status !== 'pending_confirmation') {
                    return false;
                }
            }

            $termsChanged = (isset($updates['total_hours']) && $updates['total_hours'] !== (float) $exchange->total_hours)
                || (isset($updates['split_type']) && $updates['split_type'] !== $exchange->split_type);
            if ($termsChanged) {
                $this->resetConfirmations($id);
            }

            DB::table('group_exchanges')
                ->where('id', $id)
                ->where('tenant_id', $tenantId)
                ->update($updates + ['updated_at' => now()]);

            return true;
        });
    }

    /**
     * Update the status of an exchange.
     */
    public function updateStatus(int $id, string $status): bool
    {
        $tenantId = TenantContext::getId();

        $updates = [
            'status'     => $status,
            'updated_at' => now(),
        ];

        if ($status === 'completed') {
            $updates['completed_at'] = now();
        }

        $affected = DB::table('group_exchanges')
            ->where('id', $id)
            ->where('tenant_id', $tenantId)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->update($updates);

        return $affected > 0;
    }

    /**
     * Confirm a user's participation in an exchange.
     */
    public function confirmParticipation(int $exchangeId, int $userId): bool
    {
        return DB::transaction(function () use ($exchangeId, $userId): bool {
            if ($this->lockExchange($exchangeId)?->status !== 'pending_confirmation') {
                return false;
            }

            return DB::table('group_exchange_participants')
                ->where('group_exchange_id', $exchangeId)
                ->where('user_id', $userId)
                ->where('confirmed', 0)
                ->update(['confirmed' => 1, 'confirmed_at' => now()]) > 0;
        });
    }

    /**
     * Complete an exchange: verify all participants confirmed, create wallet transactions.
     *
     * Everything is read under the exchange lock, which update/add/remove also take, so
     * the amounts paid are exactly the ones the participants confirmed.
     *
     * @return array{success: bool, error?: string, transaction_ids?: array}
     */
    public function complete(int $exchangeId): array
    {
        return DB::transaction(function () use ($exchangeId): array {
            $exchange = $this->lockExchange($exchangeId);
            $error = $this->completionError($exchange);
            if ($error !== null) {
                return ['success' => false, 'error' => $error];
            }

            $split = $this->calculateSplit($exchangeId);
            $error = $this->splitError($exchangeId, $split);
            if ($error !== null) {
                return ['success' => false, 'error' => $error];
            }

            $transactionIds = $this->payOut($exchange, $split);

            DB::table('group_exchanges')
                ->where('id', $exchangeId)
                ->where('tenant_id', TenantContext::getId())
                ->update(['status' => 'completed', 'completed_at' => now(), 'updated_at' => now()]);

            return ['success' => true, 'transaction_ids' => $transactionIds];
        });
    }

    private function lockExchange(int $exchangeId): ?object
    {
        return DB::table('group_exchanges')
            ->where('id', $exchangeId)
            ->where('tenant_id', TenantContext::getId())
            ->lockForUpdate()
            ->first();
    }

    private static function isFinal(object $exchange): bool
    {
        return in_array($exchange->status, ['completed', 'cancelled'], true);
    }

    /** Anyone who confirmed agreed to the old terms, so they must confirm again. */
    private function resetConfirmations(int $exchangeId): void
    {
        DB::table('group_exchange_participants')
            ->where('group_exchange_id', $exchangeId)
            ->update(['confirmed' => 0, 'confirmed_at' => null]);
    }

    private function completionError(?object $exchange): ?string
    {
        if (! $exchange) {
            return __('api.not_found', ['model' => 'Exchange']);
        }
        if ($exchange->status !== 'pending_confirmation') {
            return match ($exchange->status) {
                'completed' => __('api_controllers_1.group_exchange.already_completed'),
                'cancelled' => __('api_controllers_1.group_exchange.exchange_cancelled'),
                default     => __('api_controllers_1.group_exchange.not_ready'),
            };
        }

        $unconfirmed = DB::table('group_exchange_participants')
            ->where('group_exchange_id', $exchange->id)
            ->where('confirmed', 0)
            ->exists();

        return $unconfirmed ? __('api_controllers_1.group_exchange.unconfirmed') : null;
    }

    /**
     * Custom splits are user input: what providers earn must equal what receivers pay,
     * otherwise completing the exchange would mint (or destroy) credits.
     */
    private function splitError(int $exchangeId, array $split): ?string
    {
        $earned = array_sum(self::centsByUser($split, 'provider'));
        $owed = self::centsByUser($split, 'receiver');
        if ($earned <= 0 || $earned !== array_sum($owed)) {
            return __('api_controllers_1.group_exchange.split_unbalanced');
        }

        // Ascending id avoids deadlocks between exchanges that share members.
        $balances = DB::table('users')
            ->where('tenant_id', TenantContext::getId())
            ->whereIn('id', array_column($split, 'user_id'))
            ->orderBy('id')
            ->lockForUpdate()
            ->pluck('balance', 'id');

        foreach ($split as $entry) {
            if (! $balances->has($entry['user_id'])) {
                return __('api.user_not_found');
            }
        }
        foreach ($owed as $userId => $cents) {
            if ((int) round((float) $balances[$userId] * 100) < $cents) {
                Log::warning('[GroupExchange] receiver cannot cover their share', [
                    'exchange_id' => $exchangeId, 'user_id' => $userId,
                ]);

                return __('api_controllers_1.group_exchange.receiver_insufficient');
            }
        }

        return null;
    }

    /** @return array<int, int> user id => hundredths of an hour */
    private static function centsByUser(array $split, string $role): array
    {
        $cents = [];
        foreach ($split as $entry) {
            $amount = (int) round((float) $entry['hours'] * 100);
            if ($entry['role'] === $role && $amount > 0) {
                $cents[$entry['user_id']] = $amount;
            }
        }

        return $cents;
    }

    /**
     * Move the hours from receivers to providers, with one ledger row per pair so every
     * balance change is explained by the wallet history.
     *
     * @return array<int, int> transaction ids
     */
    private function payOut(object $exchange, array $split): array
    {
        $tenantId = TenantContext::getId();
        $owed = self::centsByUser($split, 'receiver');
        $ids = [];

        foreach (self::centsByUser($split, 'provider') as $providerId => $due) {
            while ($due > 0) {
                $receiverId = array_key_first($owed);
                $cents = min($due, $owed[$receiverId]);
                $due -= $cents;
                $owed[$receiverId] -= $cents;
                if ($owed[$receiverId] === 0) {
                    unset($owed[$receiverId]);
                }
                if ($receiverId === $providerId) {
                    continue; // paying oneself changes nothing
                }

                $hours = $cents / 100;
                DB::table('users')->where('id', $receiverId)->where('tenant_id', $tenantId)->decrement('balance', $hours);
                DB::table('users')->where('id', $providerId)->where('tenant_id', $tenantId)->increment('balance', $hours);
                $ids[] = (int) DB::table('transactions')->insertGetId([
                    'tenant_id'        => $tenantId,
                    'sender_id'        => $receiverId,
                    'receiver_id'      => $providerId,
                    'amount'           => $hours,
                    'description'      => $exchange->title,
                    'status'           => 'completed',
                    'transaction_type' => 'exchange',
                    'created_at'       => now(),
                ]);
            }
        }

        return $ids;
    }
}
