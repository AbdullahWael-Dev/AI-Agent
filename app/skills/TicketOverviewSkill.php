<?php

namespace App\Skills;

class TicketOverviewSkill implements SkillInterface
{
    public static function name(): string
    {
        return 'ticket_overview';
    }

    public static function description(): string
    {
        return 'Use this when the user asks about ticket details or status.';
    }

    public static function instructions(): string
    {
        return <<<'TEXT'
        1- Use get_ticket to get ticket details.
        2- Use get_user with assignedUserId from the ticket.
        3- Only return information from tools.
        4- Suggest a next step for the user.
        TEXT;
    }
}