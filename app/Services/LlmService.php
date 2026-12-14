<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LlmService
{
    private string $model;

    private string $baseUrl;

    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key');
        $this->baseUrl = config('services.groq.url');
        $this->model = config('services.groq.model') ?? 'openai/gpt-oss-20b';
    }


    public function generate(array $input, string $instructions, array $tools = []): array
    {
        return Http::withToken($this->apiKey)
            ->post($this->baseUrl . '/responses', [
                'model' => $this->model,
                'instructions' => $instructions,
                'input' => $input,
                'tools' => $tools,
            ])
            ->throw()
            ->json();
    }
}
