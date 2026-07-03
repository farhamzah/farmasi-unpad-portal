<?php

namespace App\Support;

final class AttendanceSessionStatuses
{
    public const DRAFT = 'draft';
    public const OPEN = 'open';
    public const CLOSED = 'closed';
    public const ARCHIVED = 'archived';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::DRAFT,
            self::OPEN,
            self::CLOSED,
            self::ARCHIVED,
        ];
    }
}
