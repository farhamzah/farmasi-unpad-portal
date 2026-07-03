<?php

namespace App\Support;

final class EventModes
{
    public const OFFLINE = 'offline';
    public const ONLINE = 'online';
    public const HYBRID = 'hybrid';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::OFFLINE,
            self::ONLINE,
            self::HYBRID,
        ];
    }
}
