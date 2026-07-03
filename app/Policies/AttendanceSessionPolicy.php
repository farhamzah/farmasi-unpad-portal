<?php

namespace App\Policies;

use App\Models\AttendanceSession;
use App\Models\Event;
use App\Models\User;
use App\Support\EventStatuses;
use App\Support\UserRoles;

class AttendanceSessionPolicy
{
    public function create(User $user, Event $event): bool
    {
        if (! $user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])) {
            return false;
        }

        return in_array($event->status, [EventStatuses::APPROVED, EventStatuses::PUBLISHED], true)
            && $user->canManageDepartment($event->department_id);
    }

    public function manage(User $user, AttendanceSession $session): bool
    {
        return $user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])
            && $user->canManageDepartment($session->event->department_id);
    }

    public function checkIn(User $user, AttendanceSession $session): bool
    {
        return $session->event->status === EventStatuses::PUBLISHED;
    }
}
