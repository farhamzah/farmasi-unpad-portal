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
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::SUPER_ADMIN_FAKULTAS => 'Super Admin Fakultas',
            self::ADMIN_DEPARTEMEN => 'Admin Departemen',
            self::KEPALA_DEPARTEMEN => 'Kepala Departemen',
            self::PEMBIMBING => 'Pembimbing',
            self::MAHASISWA => 'Mahasiswa',
            self::SIVITAS_VIEWER => 'Sivitas Viewer',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_keys(self::labels());
    }

    public static function label(string $role): string
    {
        return self::labels()[$role] ?? $role;
    }
}
