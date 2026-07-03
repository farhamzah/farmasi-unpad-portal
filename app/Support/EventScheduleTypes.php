<?php

namespace App\Support;

final class EventScheduleTypes
{
    public const WEEKLY = 'weekly';
    public const SCHEDULED = 'scheduled';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::WEEKLY,
            self::SCHEDULED,
        ];
    }
}
