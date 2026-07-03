<?php

namespace App\Policies;

use App\Models\Department;
use App\Models\User;
use App\Support\DepartmentScope;

class DepartmentPolicy
{
    public function view(User $user, Department $department): bool
    {
        return DepartmentScope::canView($user, $department);
    }

    public function manage(User $user, Department $department): bool
    {
        return DepartmentScope::canManage($user, $department);
    }
}
