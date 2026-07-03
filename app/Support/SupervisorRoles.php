<?php

namespace App\Support;

final class SupervisorRoles
{
    public const PRIMARY = 'primary';
    public const CO_SUPERVISOR = 'co_supervisor';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::PRIMARY,
            self::CO_SUPERVISOR,
        ];
    }
}
