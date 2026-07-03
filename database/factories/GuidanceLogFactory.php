<?php

namespace Database\Factories;

use App\Models\GuidanceLog;
use App\Models\Student;
use App\Models\User;
use App\Support\GuidanceLogStatuses;
use App\Support\GuidanceMeetingModes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GuidanceLog>
 */
class GuidanceLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'created_by_user_id' => User::factory(),
            'reviewed_by_lecturer_id' => null,
            'reviewed_by_user_id' => null,
            'meeting_date' => now()->subDays(fake()->numberBetween(1, 14))->toDateString(),
            'meeting_mode' => fake()->randomElement(GuidanceMeetingModes::values()),
            'topic' => 'Topik Bimbingan Dummy '.fake()->words(3, true),
            'summary' => fake()->paragraph(),
            'supervisor_direction' => fake()->optional()->sentence(),
            'action_items' => fake()->optional()->sentence(),
            'deadline' => now()->addDays(fake()->numberBetween(7, 21))->toDateString(),
            'status' => GuidanceLogStatuses::DRAFT,
            'submitted_at' => null,
            'reviewed_at' => null,
            'review_notes' => null,
        ];
    }

    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => GuidanceLogStatuses::SUBMITTED,
            'submitted_at' => now(),
        ]);
    }

    public function revisionRequested(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => GuidanceLogStatuses::REVISION_REQUESTED,
            'submitted_at' => now()->subDay(),
            'reviewed_at' => now(),
            'review_notes' => 'Mohon perjelas action item berikutnya.',
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => GuidanceLogStatuses::APPROVED,
            'submitted_at' => now()->subDay(),
            'reviewed_at' => now(),
            'review_notes' => 'Disetujui.',
        ]);
    }
}
