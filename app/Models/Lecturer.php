<?php

namespace App\Models;

use Database\Factories\LecturerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecturer extends Model
{
    /** @use HasFactory<LecturerFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'employee_number',
        'nidn',
        'name',
        'email',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @return HasMany<DepartmentHead, $this>
     */
    public function departmentHeadAssignments(): HasMany
    {
        return $this->hasMany(DepartmentHead::class);
    }

    /**
     * @return HasMany<StudentSupervisor, $this>
     */
    public function supervisedStudents(): HasMany
    {
        return $this->hasMany(StudentSupervisor::class);
    }

    /**
     * @return HasMany<EventRegistration, $this>
     */
    public function primarySupervisedEventRegistrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class, 'primary_supervisor_id');
    }

    /**
     * @return HasMany<GuidanceLog, $this>
     */
    public function reviewedGuidanceLogs(): HasMany
    {
        return $this->hasMany(GuidanceLog::class, 'reviewed_by_lecturer_id');
    }
}
