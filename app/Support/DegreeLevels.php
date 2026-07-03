<?php

namespace App\Support;

final class DegreeLevels
{
    public const S1 = 'S1';
    public const S2 = 'S2';
    public const S3 = 'S3';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::S1,
            self::S2,
            self::S3,
        ];
    }
}
