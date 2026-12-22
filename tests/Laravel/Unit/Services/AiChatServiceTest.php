<?php
// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

namespace Tests\Laravel\Unit\Services;

use Tests\Laravel\TestCase;
use App\Services\AiChatService;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AiChatServiceTest extends TestCase
{
    use DatabaseTransactions;

    private AiChatService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AiChatService();
    }

    public function test_chat_returns_error_when_api_key_missing(): void
    {
        config(['services.openai.api_key' => null]);

        $result = $this->service->chat(1, 'Hello');

        $this->assertTrue($result['error']);
        $this->assertSame('AI chat is not configured.', $result['reply']);
    }

    public function test_chat_calls_openai_and_saves_message(): void
    {
        config(['services.openai.api_key' => 'test-key']);

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Hello there!']]],
            ]),
        ]);

        $userId = (int) User::factory()->forTenant($this->testTenantId)->create()->id;

        $result = $this->service->chat($userId, 'Hi');

        $this->assertFalse($result['error']);
        $this->assertSame('Hello there!', $result['reply']);

        $history = $this->service->getHistory($userId);
        $this->assertEqualsCanonicalizing(['Hi', 'Hello there!'], array_column($history, 'content'));
    }

    public function test_chat_returns_error_on_http_failure(): void
    {
        config(['services.openai.api_key' => 'test-key']);

        Http::fake([
            'api.openai.com/*' => Http::response([], 500),
        ]);

        Log::shouldReceive('error')->once();

        $result = $this->service->chat(1, 'Hi');

        $this->assertTrue($result['error']);
    }

    public function test_streamChat_returns_config_array(): void
    {
        $result = $this->service->streamChat(1, 'Hello', ['model' => 'gpt-4']);

        $this->assertSame('gpt-4', $result['model']);
        $this->assertTrue($result['stream']);
        $this->assertSame(1024, $result['max_tokens']);
    }

    public function test_streamChat_clamps_max_tokens_to_4096(): void
    {
        $result = $this->service->streamChat(1, 'Hello', ['max_tokens' => 10000]);

        $this->assertSame(4096, $result['max_tokens']);
    }

    public function test_getHistory_returns_array(): void
    {
        $userId = (int) User::factory()->forTenant($this->testTenantId)->create()->id;

        $result = $this->service->getHistory($userId);
        $this->assertSame([], $result);
    }

    public function test_getHistory_clamps_limit_to_200(): void
    {
        $userId = (int) User::factory()->forTenant($this->testTenantId)->create()->id;
        $conversationId = DB::table('ai_conversations')->insertGetId([
            'tenant_id' => $this->testTenantId,
            'user_id' => $userId,
            'title' => 'Clamp test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('ai_messages')->insert(array_map(fn ($i) => [
            'conversation_id' => $conversationId,
            'role' => 'user',
            'content' => "Message {$i}",
            'created_at' => now(),
        ], range(1, 205)));

        $this->assertCount(200, $this->service->getHistory($userId, 500));
    }
}
