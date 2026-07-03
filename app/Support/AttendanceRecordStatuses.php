<?php

namespace App\Support;

final class AttendanceRecordStatuses
{
    public const CHECKED_IN = 'checked_in';
    public const CHECKED_OUT = 'checked_out';
    public const VALID = 'valid';
    public const NEEDS_REVIEW = 'needs_review';
    public const INVALID = 'invalid';
    public const MANUAL_VALID = 'manual_valid';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::CHECKED_IN,
            self::CHECKED_OUT,
            self::VALID,
            self::NEEDS_REVIEW,
            self::INVALID,
            self::MANUAL_VALID,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function reviewValues(): array
    {
        return [
            self::VALID,
            self::NEEDS_REVIEW,
            self::INVALID,
            self::MANUAL_VALID,
        ];
    }
}
