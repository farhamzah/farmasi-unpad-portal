<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\Flyer;
use App\Models\User;
use App\Support\UserRoles;

class FlyerPolicy
{
    public function create(User $user, Event $event): bool
    {
        if (! $user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])) {
            return false;
        }

        return $user->canManageDepartment($event->department_id);
    }

    public function view(User $user, Flyer $flyer): bool
    {
        return $user->canManageDepartment($flyer->event->department_id);
    }
}
