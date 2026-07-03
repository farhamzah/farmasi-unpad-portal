<?php

namespace App\Actions;

use App\Models\AttendanceRecord;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\ZoomAttendanceReportRow;
use App\Support\AttendanceRecordStatuses;
use App\Support\ZoomAttendanceDuration;
use App\Support\ZoomReportRowMatchStatuses;

class ManuallyMatchZoomAttendanceRow
{
    public function __construct(private readonly ResolveZoomAttendanceSession $resolveSession)
    {
    }

    public function handle(ZoomAttendanceReportRow $row, User $matchedUser, User $reviewer, ?string $notes = null): ZoomAttendanceReportRow
    {
        $row->loadMissing(['event', 'report', 'attendanceSession']);
        $matchedUser->loadMissing('student');
        $session = $row->attendanceSession ?? $row->report?->attendanceSession ?? $this->resolveSession->handle($row->event, $reviewer);
        $threshold = ZoomAttendanceDuration::thresholdMinutes($row->event);
        $status = ZoomAttendanceDuration::statusFor($row->event, $row->duration_minutes);
        $record = AttendanceRecord::query()
            ->where('attendance_session_id', $session->id)
            ->where('user_id', $matchedUser->id)
            ->first();

        if (! $record || ! $this->preservesManualReview($record)) {
            $record = AttendanceRecord::query()->updateOrCreate(
                [
                    'attendance_session_id' => $session->id,
                    'user_id' => $matchedUser->id,
                ],
                [
                    'event_id' => $row->event_id,
                    'student_id' => $matchedUser->student?->id,
                    'check_in_at' => $row->join_time,
                    'check_out_at' => $row->leave_time,
                    'status' => $status,
                    'validation_notes' => 'Zoom duration: '.$row->duration_minutes.' minutes; threshold: '.$threshold.' minutes. Manual match.',
                ],
            );
        }

        $row->forceFill([
            'attendance_session_id' => $session->id,
            'matched_user_id' => $matchedUser->id,
            'matched_student_id' => $matchedUser->student?->id,
            'match_status' => ZoomReportRowMatchStatuses::MANUALLY_MATCHED,
            'attendance_record_id' => $record->id,
        ])->save();

        $row->report?->forceFill([
            'matched_rows' => $row->report->rows()
                ->whereIn('match_status', [ZoomReportRowMatchStatuses::MATCHED, ZoomReportRowMatchStatuses::MANUALLY_MATCHED])
                ->count(),
            'unmatched_rows' => $row->report->rows()
                ->where('match_status', ZoomReportRowMatchStatuses::UNMATCHED)
                ->count(),
        ])->save();

        AuditLog::query()->create([
            'user_id' => $reviewer->id,
            'auditable_type' => ZoomAttendanceReportRow::class,
            'auditable_id' => $row->id,
            'action' => 'zoom_report_row.manually_matched',
            'metadata' => [
                'matched_user_id' => $matchedUser->id,
                'attendance_record_id' => $record->id,
                'notes' => $notes,
            ],
        ]);

        return $row->refresh();
    }

    private function preservesManualReview(AttendanceRecord $record): bool
    {
        return $record->reviewed_by_user_id !== null
            && in_array($record->status, [AttendanceRecordStatuses::MANUAL_VALID, AttendanceRecordStatuses::INVALID], true);
    }
}
