<?php

namespace App\Support;

final class ZoomReportRowMatchStatuses
{
    public const MATCHED = 'matched';
    public const UNMATCHED = 'unmatched';
    public const MANUALLY_MATCHED = 'manually_matched';
    public const IGNORED = 'ignored';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::MATCHED,
            self::UNMATCHED,
            self::MANUALLY_MATCHED,
            self::IGNORED,
        ];
    }
}
