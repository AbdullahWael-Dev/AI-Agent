<?php

namespace App\Skills;

class SkillRegistry
{
    private array $skills = [
        TicketOverviewSkill::class,
        ReplyTicketSkill::class,
    ];

    public function getInstructions(): string
    {
        return collect($this->skills)
            ->map(fn (string $skill) => implode("\n", [
                'Skill: ' . $skill::name(),
                'When to use: ' . $skill::description(),
                $skill::instructions(),
            ]))
            ->implode("\n\n");
    }
}