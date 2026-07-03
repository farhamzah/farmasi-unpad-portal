<?php

namespace App\Actions;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\User;
use App\Support\AttendanceRecordStatuses;
use App\Support\GeoDistance;
use App\Support\IpRangeMatcher;
use Illuminate\Validation\ValidationException;

class CheckInAttendance
{
    /**
     * @param array<string, mixed> $data
     */
    public function handle(AttendanceSession $session, User $user, array $data, ?string $ip): AttendanceRecord
    {
        $session->loadMissing('event');

        if (! $session->isOpenForCheckIn()) {
            throw ValidationException::withMessages([
                'attendance_session' => 'Attendance session is not open.',
            ]);
        }

        if (! $session->hasValidToken($data['token'] ?? null)) {
            throw ValidationException::withMessages([
                'token' => 'Attendance token is invalid or expired.',
            ]);
        }

        if ($session->records()->where('user_id', $user->id)->exists()) {
            throw ValidationException::withMessages([
                'attendance_record' => 'You already checked in for this attendance session.',
            ]);
        }

        [$locationValid, $ipValid, $notes] = $this->validateCheckIn($session, $data, $ip);
        $needsReview = $locationValid === false || $ipValid === false;

        return AttendanceRecord::query()->create([
            'attendance_session_id' => $session->id,
            'event_id' => $session->event_id,
            'user_id' => $user->id,
            'student_id' => $user->student?->id,
            'check_in_at' => now(),
            'check_in_ip' => $ip,
            'check_in_latitude' => $data['latitude'] ?? null,
            'check_in_longitude' => $data['longitude'] ?? null,
            'location_valid' => $locationValid,
            'ip_valid' => $ipValid,
            'validation_notes' => $notes ? implode(' ', $notes) : null,
            'status' => $needsReview
                ? AttendanceRecordStatuses::NEEDS_REVIEW
                : AttendanceRecordStatuses::CHECKED_IN,
        ]);
    }

    /**
     * @param array<string, mixed> $data
     * @return array{0: bool|null, 1: bool|null, 2: array<int, string>}
     */
    private function validateCheckIn(AttendanceSession $session, array $data, ?string $ip): array
    {
        $notes = [];
        $locationValid = null;
        $ipValid = null;

        if ($session->require_location) {
            $latitude = isset($data['latitude']) ? (float) $data['latitude'] : null;
            $longitude = isset($data['longitude']) ? (float) $data['longitude'] : null;

            if ($latitude === null || $longitude === null || ! $session->latitude || ! $session->longitude || ! $session->radius_meters) {
                $locationValid = false;
                $notes[] = 'Location is required but missing or session location is incomplete.';
            } else {
                $distance = GeoDistance::meters(
                    (float) $session->latitude,
                    (float) $session->longitude,
                    $latitude,
                    $longitude,
                );
                $locationValid = $distance <= $session->radius_meters;

                if (! $locationValid) {
                    $notes[] = 'Submitted location is outside the allowed radius.';
                }
            }
        }

        if ($session->require_ip) {
            $ipValid = IpRangeMatcher::matches($ip, $session->allowed_ip_ranges);

            if (! $ipValid) {
                $notes[] = 'Request IP is not in the allowed list.';
            }
        }

        return [$locationValid, $ipValid, $notes];
    }
}
