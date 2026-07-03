<?php

namespace App\Policies;

use App\Models\AttendanceRecord;
use App\Models\User;
use App\Support\UserRoles;

class AttendanceRecordPolicy
{
    public function review(User $user, AttendanceRecord $record): bool
    {
        return $user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])
            && $user->canManageDepartment($record->event->department_id);
    }
}
