<?php

namespace Database\Factories;

use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudentSupervisor;
use App\Support\SupervisorRoles;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentSupervisor>
 */
class StudentSupervisorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'lecturer_id' => Lecturer::factory(),
            'supervisor_role' => SupervisorRoles::PRIMARY,
            'order_number' => 1,
            'is_active' => true,
        ];
    }

    public function coSupervisor(): static
    {
        return $this->state(fn (array $attributes) => [
            'supervisor_role' => SupervisorRoles::CO_SUPERVISOR,
            'order_number' => 2,
        ]);
    }
}
