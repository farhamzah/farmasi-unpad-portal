<?php

namespace Database\Factories;

use App\Models\AttendanceSession;
use App\Models\Event;
use App\Models\User;
use App\Support\AttendanceSessionStatuses;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AttendanceSession>
 */
class AttendanceSessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory()->published(),
            'created_by_user_id' => User::factory(),
            'title' => 'Sesi Presensi Dummy',
            'opens_at' => now()->subHour(),
            'closes_at' => now()->addHours(2),
            'token' => Str::upper(Str::random(10)),
            'token_rotated_at' => now(),
            'token_expires_at' => now()->addMinutes(30),
            'require_location' => false,
            'require_ip' => false,
            'allowed_ip_ranges' => null,
            'latitude' => null,
            'longitude' => null,
            'radius_meters' => null,
            'status' => AttendanceSessionStatuses::DRAFT,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceSessionStatuses::OPEN,
            'opens_at' => now()->subHour(),
            'closes_at' => now()->addHours(2),
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttendanceSessionStatuses::CLOSED,
        ]);
    }
}
