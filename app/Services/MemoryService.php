<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class MemoryService
{
    public function get(string $conversationId): array
    {
        return Cache::store('file')->get("chat:{$conversationId}", []);
    }

    public function add(string $conversationId, string $message, string $reply): void
    {
        $history = $this->get($conversationId);

        $history[] = ['role' => 'user', 'content' => $message];
        $history[] = ['role' => 'assistant', 'content' => $reply];
        Cache::store('file')->put("chat:{$conversationId}", array_slice($history, -10), now()->addHour());
    }
}