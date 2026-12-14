<?php
namespace App\Tools;
class GetUserTool implements ToolInterface
{
    public static function definition(): array
    {
        return [
            'type' => 'function',
            'name' => 'get_user',
            'description' => 'Get user details by id. Use it when the user asks about a person, such as a ticket owner.',
            'strict' => true,
            'parameters' => [
                'type' => 'object',
                'properties' => [
                    'user_id' => [
                        'type' => 'integer',
                        'description' => 'ID of the requested user',
                    ],
                ],
                'required' => ['user_id'],
                'additionalProperties' => false,
            ],
        ];
    }

    public static function execute(array $args): array
    {
        $userId = (int) $args['user_id'];
        $users = [
            1 => ['id' => 1, 'name' => 'Ahmed Ali', 'email' => 'ahmed@example.com'],
            2 => ['id' => 2, 'name' => 'Sara Mohamed', 'email' => 'sara@example.com'],
        ];

        return $users[$userId] ?? ['error' => 'User not found'];
    }
}