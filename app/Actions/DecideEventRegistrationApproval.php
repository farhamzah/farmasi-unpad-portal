<?php

namespace App\Actions;

use App\Models\EventRegistration;
use App\Models\EventRegistrationApproval;
use App\Models\User;
use App\Support\ApprovalDecisions;
use App\Support\ApprovalRoles;
use App\Support\EventRegistrationStatuses;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DecideEventRegistrationApproval
{
    public function asSupervisor(
        EventRegistration $registration,
        User $approver,
        string $decision,
        ?string $comments = null,
    ): EventRegistrationApproval {
        if ($decision === ApprovalDecisions::REJECTED) {
            throw ValidationException::withMessages([
                'decision' => 'Supervisor can approve or request revision only.',
            ]);
        }

        return $this->record(
            registration: $registration,
            approver: $approver,
            approverRole: ApprovalRoles::SUPERVISOR,
            decision: $decision,
            comments: $comments,
        );
    }

    public function asDepartmentHead(
        EventRegistration $registration,
        User $approver,
        string $decision,
        ?string $comments = null,
    ): EventRegistrationApproval {
        return $this->record(
            registration: $registration,
            approver: $approver,
            approverRole: ApprovalRoles::DEPARTMENT_HEAD,
            decision: $decision,
            comments: $comments,
        );
    }

    private function record(
        EventRegistration $registration,
        User $approver,
        string $approverRole,
        string $decision,
        ?string $comments,
    ): EventRegistrationApproval {
        return DB::transaction(function () use ($registration, $approver, $approverRole, $decision, $comments): EventRegistrationApproval {
            $registration->loadMissing('event.department', 'primarySupervisor', 'student');

            $approval = EventRegistrationApproval::query()->create([
                'event_registration_id' => $registration->id,
                'approver_user_id' => $approver->id,
                'approver_role' => $approverRole,
                'lecturer_id' => $approver->lecturer?->id,
                'department_id' => $registration->event->department_id,
                'decision' => $decision,
                'comments' => $comments,
                'decided_at' => now(),
            ]);

            $this->applyStatusTransition($registration, $approverRole, $decision);

            return $approval;
        });
    }

    private function applyStatusTransition(EventRegistration $registration, string $approverRole, string $decision): void
    {
        if ($approverRole === ApprovalRoles::SUPERVISOR) {
            if ($decision === ApprovalDecisions::APPROVED) {
                $registration->update([
                    'status' => EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW,
                    'supervisor_approved_at' => now(),
                ]);

                return;
            }

            $registration->update([
                'status' => EventRegistrationStatuses::REVISION_REQUESTED,
            ]);

            return;
        }

        if ($decision === ApprovalDecisions::APPROVED) {
            $registration->update([
                'status' => EventRegistrationStatuses::DEPARTMENT_HEAD_APPROVED,
                'department_head_approved_at' => now(),
            ]);

            return;
        }

        $registration->update([
            'status' => $decision === ApprovalDecisions::REJECTED
                ? EventRegistrationStatuses::CANCELLED
                : EventRegistrationStatuses::REVISION_REQUESTED,
        ]);
    }
}
