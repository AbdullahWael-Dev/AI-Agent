<?php

namespace App\Tools;

class GetTicketTool implements ToolInterface
{
    public static function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'get_ticket',
            'description' => 'Get ticket details by its id. Use this when user asks about ticket details.',
            'strict' => true,

            'parameters' => [
                'type' => 'object',

                'properties' => [
                    'ticket_id' => [
                        'type' => 'integer',
                        'description' => 'ID of requested ticket',
                    ],
                ],

                'required' => ['ticket_id'],
                'additionalProperties' => false,
            ],
        ];
    }
    public static function execute(array $args): array
    {
        $ticketId =  (int) $args['ticket_id'];
        $tickets = [
            101 => ['id' => 101, 'title' => 'Login page not working', 'status' => 'open', 'priority' => 'high', 'user_id' => 1],
            102 => ['id' => 102, 'title' => 'Invoice PDF is empty', 'status' => 'closed', 'priority' => 'low', 'user_id' => 2],
        ];

        return $tickets[$ticketId] ?? ['error' => 'Ticket not found'];
    }
}
