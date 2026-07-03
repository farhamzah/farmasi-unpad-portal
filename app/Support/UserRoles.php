<?php

namespace App\Support;

final class UserRoles
{
    public const SUPER_ADMIN_FAKULTAS = 'super_admin_fakultas';
    public const ADMIN_DEPARTEMEN = 'admin_departemen';
    public const KEPALA_DEPARTEMEN = 'kepala_departemen';
    public const PEMBIMBING = 'pembimbing';
    public const MAHASISWA = 'mahasiswa';
    public const SIVITAS_VIEWER = 'sivitas_viewer';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::SUPER_ADMIN_FAKULTAS,
            self::ADMIN_DEPARTEMEN,
            self::KEPALA_DEPARTEMEN,
            self::PEMBIMBING,
            self::MAHASISWA,
            self::SIVITAS_VIEWER,
        ];
    }
}
