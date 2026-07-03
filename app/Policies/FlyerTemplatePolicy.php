<?php

namespace App\Policies;

use App\Models\User;
use App\Support\UserRoles;

class FlyerTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS);
    }
}
