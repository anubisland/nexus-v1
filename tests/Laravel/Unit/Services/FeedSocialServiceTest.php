<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use Tests\Laravel\TestCase;
use App\Services\FeedSocialService;
use Illuminate\Support\Facades\DB;
use Mockery;

class FeedSocialServiceTest extends TestCase
{
    private FeedSocialService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new FeedSocialService();
        // getTrendingHashtags uses DB::raw() for aggregate expressions
        DB::shouldReceive('raw')->andReturnUsing(fn ($v) => new \Illuminate\Database\Query\Expression($v));
    }

    public function test_sharePost_returns_share_id(): void
    {
        DB::shouldReceive('table->insertGetId')->andReturn(42);
        DB::shouldReceive('table->where->where->increment')->once();

        $result = $this->service->sharePost(1, 5, 'Great post!');
        $this->assertEquals(42, $result);
    }

    public function test_getTrendingHashtags_returns_array(): void
    {
        $query = Mockery::mock();
        foreach (['join', 'where', 'select', 'groupBy', 'orderByDesc', 'limit'] as $method) {
            $query->shouldReceive($method)->andReturnSelf();
        }
        $query->shouldReceive('get')->andReturn(collect([(object) ['hashtag' => 'timebank', 'usage_count' => 10]]));

        DB::shouldReceive('table')->with('post_hashtags as ph')->andReturn($query);
        DB::shouldReceive('raw')->andReturnUsing(fn ($sql) => new \Illuminate\Database\Query\Expression($sql));

        $result = $this->service->getTrendingHashtags();
        $this->assertCount(1, $result);
        $this->assertEquals('timebank', $result[0]['hashtag']);
    }
}
