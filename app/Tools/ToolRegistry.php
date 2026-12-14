<?php

namespace App\Tools;

class ToolRegistry
{
    private array $tools = [
        GetTicketTool::class,
        GetUserTool::class,
    ];

    public function getDefinitions(): array
    {
        return array_map(fn (string $tool) => $tool::definition(), $this->tools);
    }

    public function execute(string $name, array $args): array
    {
        foreach ($this->tools as $tool) {
            if ($tool::definition()['name'] === $name) {
                return $tool::execute($args);
            }
        }

        return ['error' => 'Unknown tool'];
    }
}