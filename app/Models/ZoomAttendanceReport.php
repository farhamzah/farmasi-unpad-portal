<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ZoomAttendanceReport extends Model
{
    /** @use HasFactory<\Database\Factories\ZoomAttendanceReportFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'attendance_session_id',
        'uploaded_by_user_id',
        'original_filename',
        'stored_path',
        'status',
        'total_rows',
        'matched_rows',
        'unmatched_rows',
        'error_message',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'total_rows' => 'integer',
            'matched_rows' => 'integer',
            'unmatched_rows' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * @return BelongsTo<AttendanceSession, $this>
     */
    public function attendanceSession(): BelongsTo
    {
        return $this->belongsTo(AttendanceSession::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }

    /**
     * @return HasMany<ZoomAttendanceReportRow, $this>
     */
    public function rows(): HasMany
    {
        return $this->hasMany(ZoomAttendanceReportRow::class);
    }
}
