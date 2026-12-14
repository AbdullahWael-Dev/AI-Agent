<?php

namespace App\Tools;

interface ToolInterface
{
    public static function definition(): array;

    public static function execute(array $args): array;
}