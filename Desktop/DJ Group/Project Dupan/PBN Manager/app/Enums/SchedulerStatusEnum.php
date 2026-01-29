<?php

namespace App\Enums;

enum SchedulerStatusEnum: int
{
    case IDLE = 0;
    case RUNNING = 1;
    case COMPLETED = 2;

    public static function value( $name)
    {
        foreach (self::cases() as $case) {
            if ($case->name == $name) {
                return $case->value;
            }
        }
    }

    public static function name(string $value)
    {
        foreach (self::cases() as $case) {
            if ($case->value == $value) {
                return $case->name;
            }
        }
    }
}
