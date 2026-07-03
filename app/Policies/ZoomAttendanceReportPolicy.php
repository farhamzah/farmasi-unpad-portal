<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use App\Models\ZoomAttendanceReport;
use App\Models\ZoomAttendanceReportRow;
use App\Support\EventModes;
use App\Support\UserRoles;

class ZoomAttendanceReportPolicy
{
    public function upload(User $user, Event $event): bool
    {
        if (! $user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])) {
            return false;
        }

        return in_array($event->mode, [EventModes::ONLINE, EventModes::HYBRID], true)
            && $user->canManageDepartment($event->department_id);
    }

    public function manage(User $user, ZoomAttendanceReport $report): bool
    {
        return $user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])
            && $user->canManageDepartment($report->event->department_id);
    }

    public function manageRow(User $user, ZoomAttendanceReportRow $row): bool
    {
        return $user->hasAnyRole([UserRoles::SUPER_ADMIN_FAKULTAS, UserRoles::ADMIN_DEPARTEMEN])
            && $user->canManageDepartment($row->event->department_id);
    }
}
