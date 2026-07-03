<?php

namespace App\Support;

final class ZoomReportStatuses
{
    public const UPLOADED = 'uploaded';
    public const PARSED = 'parsed';
    public const PROCESSED = 'processed';
    public const FAILED = 'failed';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::UPLOADED,
            self::PARSED,
            self::PROCESSED,
            self::FAILED,
        ];
    }
}
