<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Event;
use App\Models\User;
use App\Support\EventModes;
use App\Support\EventScheduleTypes;
use App\Support\EventStatuses;
use App\Support\EventTypes;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $title = 'Seminar Dummy '.fake()->unique()->words(3, true);

        return [
            'department_id' => Department::factory(),
            'created_by_user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'description' => fake()->paragraph(),
            'event_type' => EventTypes::WEEKLY_SEMINAR,
            'schedule_type' => EventScheduleTypes::WEEKLY,
            'mode' => EventModes::HYBRID,
            'location' => 'Ruang Seminar Dummy',
            'zoom_link' => 'https://zoom.example.test/dummy-meeting',
            'starts_at' => now()->addWeek(),
            'ends_at' => now()->addWeek()->addHours(2),
            'registration_opens_at' => now()->subDay(),
            'registration_closes_at' => now()->addDays(3),
            'presenter_quota' => 5,
            'participant_quota' => 100,
            'status' => EventStatuses::DRAFT,
            'published_at' => null,
            'completed_at' => null,
            'cancelled_at' => null,
            'cancellation_reason' => null,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventStatuses::OPEN,
            'registration_opens_at' => now()->subDay(),
            'registration_closes_at' => now()->addDays(3),
        ]);
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventStatuses::PUBLISHED,
            'published_at' => now(),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventStatuses::CANCELLED,
            'cancelled_at' => now(),
            'cancellation_reason' => 'Dummy cancellation reason.',
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventStatuses::COMPLETED,
            'completed_at' => now(),
        ]);
    }
}
