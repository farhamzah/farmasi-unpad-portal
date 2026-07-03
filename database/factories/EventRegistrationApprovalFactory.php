<?php

namespace Database\Factories;

use App\Models\EventRegistration;
use App\Models\EventRegistrationApproval;
use App\Models\User;
use App\Support\ApprovalDecisions;
use App\Support\ApprovalRoles;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventRegistrationApproval>
 */
class EventRegistrationApprovalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_registration_id' => EventRegistration::factory(),
            'approver_user_id' => User::factory(),
            'approver_role' => ApprovalRoles::SUPERVISOR,
            'lecturer_id' => null,
            'department_id' => null,
            'decision' => ApprovalDecisions::APPROVED,
            'comments' => fake()->sentence(),
            'decided_at' => now(),
        ];
    }
}
