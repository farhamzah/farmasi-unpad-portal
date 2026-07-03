<?php

namespace App\Support;

use App\Models\Department;
use App\Models\User;

final class DepartmentScope
{
    public static function canManage(User $user, Department|int $department): bool
    {
        return $user->canManageDepartment($department);
    }

    public static function canView(User $user, Department|int $department): bool
    {
        return $user->canAccessDepartment($department);
    }
}
