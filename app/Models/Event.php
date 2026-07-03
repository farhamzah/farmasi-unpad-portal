<?php

namespace App\Models;

use App\Support\EventStatuses;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = [
        'department_id',
        'created_by_user_id',
        'title',
        'slug',
        'description',
        'event_type',
        'schedule_type',
        'mode',
        'location',
        'zoom_link',
        'starts_at',
        'ends_at',
        'registration_opens_at',
        'registration_closes_at',
        'presenter_quota',
        'participant_quota',
        'status',
        'published_at',
        'completed_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'registration_opens_at' => 'datetime',
            'registration_closes_at' => 'datetime',
            'published_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'presenter_quota' => 'integer',
            'participant_quota' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * @return HasMany<EventRegistration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * @return HasMany<Flyer, $this>
     */
    public function flyers(): HasMany
    {
        return $this->hasMany(Flyer::class);
    }

    /**
     * @return HasMany<AttendanceSession, $this>
     */
    public function attendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class);
    }

    /**
     * @return HasMany<AttendanceRecord, $this>
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    /**
     * @return HasMany<ZoomAttendanceReport, $this>
     */
    public function zoomAttendanceReports(): HasMany
    {
        return $this->hasMany(ZoomAttendanceReport::class);
    }

    /**
     * @return HasMany<ZoomAttendanceReportRow, $this>
     */
    public function zoomAttendanceReportRows(): HasMany
    {
        return $this->hasMany(ZoomAttendanceReportRow::class);
    }

    public function isPublished(): bool
    {
        return $this->status === EventStatuses::PUBLISHED;
    }

    public function acceptsRegistrations(): bool
    {
        if ($this->status !== EventStatuses::OPEN) {
            return false;
        }

        $now = now();

        if ($this->registration_opens_at && $now->lt($this->registration_opens_at)) {
            return false;
        }

        if ($this->registration_closes_at && $now->gt($this->registration_closes_at)) {
            return false;
        }

        return true;
    }
}
