<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use App\Tools\ToolRegistry;
use App\Skills\SkillRegistry;
use Illuminate\Support\Facades\File;

class AgentService
{
    public function __construct(
        private LlmService $llmService,
        private ToolRegistry $toolRegistry,
        private SkillRegistry $skillRegistry,
        private MemoryService $memory
    ) {}

    public function run(string $message, string $conversationId): string
    {
        $input = [
            ...$this->memory->get($conversationId),
            ['role' => 'user', 'content' => $message],
        ];

        $instructions = File::get(resource_path('agent/instructions.md'))
            . "\n\n"
            . $this->skillRegistry->getInstructions();

        for ($i = 1; $i <= config('agent.max_iterations', 5); $i++) {
            $reply = $this->llmService->generate(
                $input,
                $instructions,
                $this->toolRegistry->getDefinitions()
            );

            $toolCalls = collect($reply['output'])->where('type', 'function_call');

            if ($toolCalls->isEmpty()) {
                $text = $this->outputText($reply);
                $this->memory->add($conversationId, $message, $text);
                return $text;
            }

            array_push($input, ...$reply['output']);

            foreach ($toolCalls as $toolCall) {
                $input[] = [
                    'type' => 'function_call_output',
                    'call_id' => $toolCall['call_id'],
                    'output' => json_encode($this->executeTool($toolCall)),
                ];
            }
        }

        return 'Sorry, I could not complete your request.';
    }

    private function executeTool(array $toolCall): array
    {
        $args = json_decode($toolCall['arguments'], true, flags: JSON_THROW_ON_ERROR);
        return $this->toolRegistry->execute($toolCall['name'], $args);
    }
    private function outputText(array $response): string
    {
        return collect($response['output'])
            ->where('type', 'message')
            ->flatMap(fn(array $item) => $item['content'])
            ->where('type', 'output_text')
            ->pluck('text')
            ->implode('');
    }
}
