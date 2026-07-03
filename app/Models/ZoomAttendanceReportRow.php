<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ZoomAttendanceReportRow extends Model
{
    /** @use HasFactory<\Database\Factories\ZoomAttendanceReportRowFactory> */
    use HasFactory;

    protected $fillable = [
        'zoom_attendance_report_id',
        'attendance_session_id',
        'event_id',
        'name',
        'email',
        'join_time',
        'leave_time',
        'duration_minutes',
        'raw_payload',
        'matched_user_id',
        'matched_student_id',
        'match_status',
        'attendance_record_id',
    ];

    protected function casts(): array
    {
        return [
            'join_time' => 'datetime',
            'leave_time' => 'datetime',
            'duration_minutes' => 'integer',
            'raw_payload' => 'array',
        ];
    }

    /**
     * @return BelongsTo<ZoomAttendanceReport, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(ZoomAttendanceReport::class, 'zoom_attendance_report_id');
    }

    /**
     * @return BelongsTo<AttendanceSession, $this>
     */
    public function attendanceSession(): BelongsTo
    {
        return $this->belongsTo(AttendanceSession::class);
    }

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function matchedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'matched_user_id');
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function matchedStudent(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'matched_student_id');
    }

    /**
     * @return BelongsTo<AttendanceRecord, $this>
     */
    public function attendanceRecord(): BelongsTo
    {
        return $this->belongsTo(AttendanceRecord::class);
    }
}
