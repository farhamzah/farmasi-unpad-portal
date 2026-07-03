<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use App\Support\EventStatuses;
use App\Support\UserRoles;

class EventPolicy
{
    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            UserRoles::SUPER_ADMIN_FAKULTAS,
            UserRoles::ADMIN_DEPARTEMEN,
        ]);
    }

    public function view(User $user, Event $event): bool
    {
        return $event->status === EventStatuses::PUBLISHED
            || $user->canManageDepartment($event->department_id);
    }

    public function manage(User $user, Event $event): bool
    {
        return $user->canManageDepartment($event->department_id);
    }

    public function register(User $user, Event $event): bool
    {
        $student = $user->student;

        if (! $user->hasRole(UserRoles::MAHASISWA) || ! $student || ! $student->is_active) {
            return false;
        }

        return $event->acceptsRegistrations()
            && ! $event->registrations()->where('student_id', $student->id)->exists();
    }
}
