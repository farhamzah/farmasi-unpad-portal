<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Student;
use App\Support\EventRegistrationStatuses;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventRegistration>
 */
class EventRegistrationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory()->open(),
            'student_id' => Student::factory(),
            'submitted_by_user_id' => null,
            'title' => 'Presentasi Dummy '.fake()->words(3, true),
            'presentation_type' => 'paper',
            'journal_title' => 'Jurnal Dummy Farmasi',
            'journal_url' => 'https://drive.example.test/journal-dummy',
            'doi' => '10.0000/dummy.'.fake()->unique()->numberBetween(1000, 9999),
            'abstract' => fake()->paragraph(),
            'document_drive_link' => 'https://drive.google.com/dummy-document',
            'presentation_drive_link' => 'https://drive.google.com/dummy-presentation',
            'notes' => null,
            'primary_supervisor_id' => null,
            'status' => EventRegistrationStatuses::SUBMITTED,
            'submitted_at' => now(),
            'supervisor_approved_at' => null,
            'department_head_approved_at' => null,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (EventRegistration $registration): void {
            if (! $registration->submitted_by_user_id && $registration->student?->user_id) {
                $registration->submitted_by_user_id = $registration->student->user_id;
            }
        });
    }

    public function departmentHeadReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW,
            'supervisor_approved_at' => now(),
        ]);
    }
}
