<?php

namespace App\Models;

use App\Support\AttendanceSessionStatuses;
use Database\Factories\AttendanceSessionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceSession extends Model
{
    /** @use HasFactory<AttendanceSessionFactory> */
    use HasFactory;

    protected $fillable = [
        'event_id',
        'created_by_user_id',
        'title',
        'opens_at',
        'closes_at',
        'token',
        'token_rotated_at',
        'token_expires_at',
        'require_location',
        'require_ip',
        'allowed_ip_ranges',
        'latitude',
        'longitude',
        'radius_meters',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'opens_at' => 'datetime',
            'closes_at' => 'datetime',
            'token_rotated_at' => 'datetime',
            'token_expires_at' => 'datetime',
            'require_location' => 'boolean',
            'require_ip' => 'boolean',
            'allowed_ip_ranges' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'radius_meters' => 'integer',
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
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     * @return HasMany<AttendanceRecord, $this>
     */
    public function records(): HasMany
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

    public function isOpenForCheckIn(): bool
    {
        if ($this->status !== AttendanceSessionStatuses::OPEN) {
            return false;
        }

        $now = now();

        if ($this->opens_at && $now->lt($this->opens_at)) {
            return false;
        }

        if ($this->closes_at && $now->gt($this->closes_at)) {
            return false;
        }

        return true;
    }

    public function hasValidToken(?string $token): bool
    {
        if (! $this->token) {
            return true;
        }

        if (! $token || ! hash_equals($this->token, $token)) {
            return false;
        }

        return ! $this->token_expires_at || now()->lte($this->token_expires_at);
    }
}
