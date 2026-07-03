<?php

namespace App\Support;

final class EventTypes
{
    public const WEEKLY_SEMINAR = 'weekly_seminar';
    public const SCHEDULED_SEMINAR = 'scheduled_seminar';
    public const DEPARTMENT_SEMINAR = 'department_seminar';
    public const STUDENT_SEMINAR = 'student_seminar';
    public const GUEST_LECTURE = 'guest_lecture';
    public const WORKSHOP = 'workshop';
    public const OTHER = 'other';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::WEEKLY_SEMINAR,
            self::SCHEDULED_SEMINAR,
            self::DEPARTMENT_SEMINAR,
            self::STUDENT_SEMINAR,
            self::GUEST_LECTURE,
            self::WORKSHOP,
            self::OTHER,
        ];
    }
}
