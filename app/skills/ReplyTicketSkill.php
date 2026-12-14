<?php

namespace App\Skills;

class ReplyTicketSkill implements SkillInterface
{
    public static function name(): string
    {
        return 'reply_ticket';
    }

    public static function description(): string
    {
        return 'Use this when the user asks to write a reply to a ticket.';
    }

    public static function instructions(): string
    {
        return <<<'TEXT'
        1- Use get_ticket to get ticket details.
        2- Use get_user with assignedUserId from the ticket.
        3- Write a short, polite draft reply addressed to that user.
        4- Do not invent fixes or dates.
        5- It is only a draft. Never say it was sent.
        TEXT;
    }
}