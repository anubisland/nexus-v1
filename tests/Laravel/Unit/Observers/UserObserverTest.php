<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Observers;

use App\Jobs\SyncUserSearchIndexJob;
use App\Models\User;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Mockery;
use Tests\Laravel\TestCase;

/**
 * UserObserver no longer calls SearchService directly — it dispatches
 * SyncUserSearchIndexJob so a Meilisearch outage is retried by the queue.
 */
class UserObserverTest extends TestCase
{
    public function test_created_dispatches_index_job(): void
    {
        Bus::fake();
        $user = new User();
        $user->id = 123;

        (new UserObserver())->created($user);

        Bus::assertDispatched(SyncUserSearchIndexJob::class, fn ($job) => $job->userId === 123 && $job->action === 'index');
    }

    public function test_created_catches_dispatch_exception_and_logs(): void
    {
        $user = new User();
        $user->id = 123;

        Bus::shouldReceive('dispatch')->andThrow(new \RuntimeException('Redis down'));
        Log::shouldReceive('error')
            ->once()
            ->with('UserObserver: failed to dispatch index job', Mockery::type('array'));

        (new UserObserver())->created($user);

        $this->assertTrue(true);
    }

    public function test_updated_skips_reindex_when_no_searchable_fields_dirty(): void
    {
        Bus::fake();
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 123;
        $user->shouldReceive('getDirty')->andReturn(['last_login_at' => '2026-04-12']);

        (new UserObserver())->updated($user);

        Bus::assertNotDispatched(SyncUserSearchIndexJob::class);
    }

    public function test_updated_reindexes_when_searchable_field_changed(): void
    {
        Bus::fake();
        $user = Mockery::mock(User::class)->makePartial();
        $user->id = 123;
        $user->shouldReceive('getDirty')->andReturn(['first_name' => 'Alice', 'email' => 'a@b.c']);

        (new UserObserver())->updated($user);

        Bus::assertDispatched(SyncUserSearchIndexJob::class, fn ($job) => $job->userId === 123 && $job->action === 'index');
    }

    public function test_deleted_dispatches_remove_job(): void
    {
        Bus::fake();
        $user = new User();
        $user->id = 456;

        (new UserObserver())->deleted($user);

        Bus::assertDispatched(SyncUserSearchIndexJob::class, fn ($job) => $job->userId === 456 && $job->action === 'remove');
    }

    public function test_deleted_catches_dispatch_exception_and_logs(): void
    {
        $user = new User();
        $user->id = 456;

        Bus::shouldReceive('dispatch')->andThrow(new \RuntimeException('fail'));
        Log::shouldReceive('error')
            ->once()
            ->with('UserObserver: failed to dispatch remove-from-index job', Mockery::type('array'));

        (new UserObserver())->deleted($user);

        $this->assertTrue(true);
    }
}
