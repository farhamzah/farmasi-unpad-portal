<?php

namespace App\Models;

use App\Support\SupervisorRoles;
use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'study_program_id',
        'department_id',
        'student_number',
        'name',
        'email',
        'degree_level',
        'cohort_year',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'cohort_year' => 'integer',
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
     * @return BelongsTo<StudyProgram, $this>
     */
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    /**
     * @return BelongsTo<Department, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @return HasMany<StudentSupervisor, $this>
     */
    public function supervisors(): HasMany
    {
        return $this->hasMany(StudentSupervisor::class);
    }

    /**
     * @return HasOne<StudentSupervisor, $this>
     */
    public function primarySupervisorAssignment(): HasOne
    {
        return $this->hasOne(StudentSupervisor::class)
            ->where('supervisor_role', SupervisorRoles::PRIMARY)
            ->where('is_active', true);
    }

    /**
     * @return HasMany<EventRegistration, $this>
     */
    public function eventRegistrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * @return HasMany<GuidanceLog, $this>
     */
    public function guidanceLogs(): HasMany
    {
        return $this->hasMany(GuidanceLog::class);
    }
}
