<?php

namespace App\Actions;

use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\User;

class ReviewAttendanceRecord
{
    public function handle(AttendanceRecord $record, User $reviewer, string $status, string $notes): AttendanceRecord
    {
        $previousStatus = $record->status;

        $record->forceFill([
            'status' => $status,
            'reviewed_by_user_id' => $reviewer->id,
            'reviewed_at' => now(),
            'review_notes' => $notes,
        ])->save();

        AuditLog::query()->create([
            'user_id' => $reviewer->id,
            'auditable_type' => AttendanceRecord::class,
            'auditable_id' => $record->id,
            'action' => 'attendance_record.reviewed',
            'metadata' => [
                'previous_status' => $previousStatus,
                'new_status' => $status,
                'notes' => $notes,
            ],
        ]);

        return $record->refresh();
    }
}
