<?php

namespace App\Actions;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\User;
use App\Support\AttendanceRecordStatuses;
use Illuminate\Validation\ValidationException;

class CheckOutAttendance
{
    /**
     * @param array<string, mixed> $data
     */
    public function handle(AttendanceSession $session, User $user, array $data, ?string $ip): AttendanceRecord
    {
        if (! $session->isOpenForCheckIn()) {
            throw ValidationException::withMessages([
                'attendance_session' => 'Attendance session is not open.',
            ]);
        }

        $record = $session->records()
            ->where('user_id', $user->id)
            ->first();

        if (! $record) {
            throw ValidationException::withMessages([
                'attendance_record' => 'Check in before checking out.',
            ]);
        }

        $record->forceFill([
            'check_out_at' => now(),
            'check_out_ip' => $ip,
            'check_out_latitude' => $data['latitude'] ?? null,
            'check_out_longitude' => $data['longitude'] ?? null,
            'status' => $record->status === AttendanceRecordStatuses::NEEDS_REVIEW
                ? AttendanceRecordStatuses::NEEDS_REVIEW
                : AttendanceRecordStatuses::CHECKED_OUT,
        ])->save();

        return $record->refresh();
    }
}
