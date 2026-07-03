<?php

namespace App\Actions;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use App\Support\EventRegistrationStatuses;
use Illuminate\Support\Facades\DB;

class CreateEventRegistration
{
    /**
     * @param array<string, mixed> $data
     */
    public function handle(Event $event, User $user, array $data): EventRegistration
    {
        return DB::transaction(function () use ($event, $user, $data): EventRegistration {
            $student = $user->student()->with('primarySupervisorAssignment')->firstOrFail();
            $primarySupervisorId = $student->primarySupervisorAssignment?->lecturer_id;

            return EventRegistration::query()->create([
                ...$data,
                'event_id' => $event->id,
                'student_id' => $student->id,
                'submitted_by_user_id' => $user->id,
                'primary_supervisor_id' => $primarySupervisorId,
                'status' => EventRegistrationStatuses::SUBMITTED,
                'submitted_at' => now(),
            ]);
        });
    }
}
