<?php

namespace Database\Factories;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Event;
use App\Models\User;
use App\Support\AttendanceRecordStatuses;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AttendanceRecord>
 */
class AttendanceRecordFactory extends Factory
{
    public function definition(): array
    {
        return [
            'attendance_session_id' => AttendanceSession::factory()->open(),
            'event_id' => Event::factory()->published(),
            'user_id' => User::factory(),
            'student_id' => null,
            'check_in_at' => now(),
            'check_out_at' => null,
            'check_in_ip' => '127.0.0.1',
            'check_out_ip' => null,
            'check_in_latitude' => null,
            'check_in_longitude' => null,
            'check_out_latitude' => null,
            'check_out_longitude' => null,
            'location_valid' => null,
            'ip_valid' => null,
            'validation_notes' => null,
            'status' => AttendanceRecordStatuses::CHECKED_IN,
            'reviewed_by_user_id' => null,
            'reviewed_at' => null,
            'review_notes' => null,
        ];
    }
}
