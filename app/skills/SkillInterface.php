<?php

namespace App\Skills;

interface SkillInterface
{
    public static function name(): string;

    public static function description(): string;

    public static function instructions(): string;
}