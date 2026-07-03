<?php

namespace App\Policies;

use App\Models\EventRegistration;
use App\Models\User;
use App\Support\EventRegistrationStatuses;
use App\Support\UserRoles;

class EventRegistrationPolicy
{
    public function approveAsSupervisor(User $user, EventRegistration $registration): bool
    {
        $lecturer = $user->lecturer;

        if (! $user->hasRole(UserRoles::PEMBIMBING) || ! $lecturer || ! $lecturer->is_active) {
            return false;
        }

        return $registration->status === EventRegistrationStatuses::SUBMITTED
            && (int) $registration->primary_supervisor_id === (int) $lecturer->id;
    }

    public function approveAsDepartmentHead(User $user, EventRegistration $registration): bool
    {
        if (! $user->hasRole(UserRoles::KEPALA_DEPARTEMEN)) {
            return false;
        }

        return $registration->status === EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW
            && $user->canManageDepartment($registration->event->department_id);
    }
}
