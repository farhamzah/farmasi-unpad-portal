<?php

namespace App\Policies;

use App\Models\GuidanceLog;
use App\Models\User;
use App\Support\GuidanceLogStatuses;
use App\Support\SupervisorRoles;
use App\Support\UserRoles;

class GuidanceLogPolicy
{
    public function create(User $user): bool
    {
        $student = $user->student;

        return $user->hasRole(UserRoles::MAHASISWA)
            && $student !== null
            && $student->is_active;
    }

    public function view(User $user, GuidanceLog $guidanceLog): bool
    {
        $guidanceLog->loadMissing('student.supervisors.lecturer');

        return $this->ownsLog($user, $guidanceLog)
            || $this->isActiveSupervisor($user, $guidanceLog)
            || $this->canViewDepartment($user, $guidanceLog);
    }

    public function update(User $user, GuidanceLog $guidanceLog): bool
    {
        return $this->ownsLog($user, $guidanceLog)
            && in_array($guidanceLog->status, [
                GuidanceLogStatuses::DRAFT,
                GuidanceLogStatuses::REVISION_REQUESTED,
            ], true);
    }

    public function submit(User $user, GuidanceLog $guidanceLog): bool
    {
        return $this->ownsLog($user, $guidanceLog)
            && in_array($guidanceLog->status, [
                GuidanceLogStatuses::DRAFT,
                GuidanceLogStatuses::REVISION_REQUESTED,
            ], true);
    }

    public function review(User $user, GuidanceLog $guidanceLog): bool
    {
        return $guidanceLog->status === GuidanceLogStatuses::SUBMITTED
            && $this->isPrimarySupervisor($user, $guidanceLog);
    }

    public function comment(User $user, GuidanceLog $guidanceLog): bool
    {
        return $this->isActiveSupervisor($user, $guidanceLog);
    }

    private function ownsLog(User $user, GuidanceLog $guidanceLog): bool
    {
        $student = $user->student;

        return $user->hasRole(UserRoles::MAHASISWA)
            && $student !== null
            && $student->is_active
            && (int) $guidanceLog->student_id === (int) $student->id;
    }

    private function canViewDepartment(User $user, GuidanceLog $guidanceLog): bool
    {
        if ($user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
            return true;
        }

        $departmentId = $guidanceLog->student?->department_id;

        return $departmentId !== null
            && $user->hasAnyRole([
                UserRoles::ADMIN_DEPARTEMEN,
                UserRoles::KEPALA_DEPARTEMEN,
            ])
            && $user->canManageDepartment($departmentId);
    }

    private function isPrimarySupervisor(User $user, GuidanceLog $guidanceLog): bool
    {
        return $this->hasSupervisorAssignment($user, $guidanceLog, SupervisorRoles::PRIMARY);
    }

    private function isActiveSupervisor(User $user, GuidanceLog $guidanceLog): bool
    {
        return $this->hasSupervisorAssignment($user, $guidanceLog);
    }

    private function hasSupervisorAssignment(User $user, GuidanceLog $guidanceLog, ?string $role = null): bool
    {
        $lecturer = $user->lecturer;

        if (! $user->hasRole(UserRoles::PEMBIMBING) || ! $lecturer || ! $lecturer->is_active) {
            return false;
        }

        $query = $guidanceLog->student
            ? $guidanceLog->student->supervisors()
                ->where('lecturer_id', $lecturer->id)
                ->where('is_active', true)
            : null;

        if (! $query) {
            return false;
        }

        if ($role !== null) {
            $query->where('supervisor_role', $role);
        }

        return $query->exists();
    }
}
