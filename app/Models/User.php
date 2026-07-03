<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\UserRoles;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles')->withTimestamps();
    }

    /**
     * @return HasOne<Lecturer, $this>
     */
    public function lecturer(): HasOne
    {
        return $this->hasOne(Lecturer::class);
    }

    /**
     * @return HasOne<Student, $this>
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * @return HasMany<DepartmentAdmin, $this>
     */
    public function departmentAdminAssignments(): HasMany
    {
        return $this->hasMany(DepartmentAdmin::class);
    }

    /**
     * @return HasMany<Event, $this>
     */
    public function createdEvents(): HasMany
    {
        return $this->hasMany(Event::class, 'created_by_user_id');
    }

    /**
     * @return HasMany<EventRegistration, $this>
     */
    public function submittedEventRegistrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class, 'submitted_by_user_id');
    }

    /**
     * @return HasMany<FlyerTemplate, $this>
     */
    public function createdFlyerTemplates(): HasMany
    {
        return $this->hasMany(FlyerTemplate::class, 'created_by_user_id');
    }

    /**
     * @return HasMany<Flyer, $this>
     */
    public function generatedFlyers(): HasMany
    {
        return $this->hasMany(Flyer::class, 'generated_by_user_id');
    }

    /**
     * @return HasMany<AttendanceSession, $this>
     */
    public function createdAttendanceSessions(): HasMany
    {
        return $this->hasMany(AttendanceSession::class, 'created_by_user_id');
    }

    /**
     * @return HasMany<AttendanceRecord, $this>
     */
    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    /**
     * @return HasMany<AttendanceRecord, $this>
     */
    public function reviewedAttendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class, 'reviewed_by_user_id');
    }

    /**
     * @return HasMany<AuditLog, $this>
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * @return HasMany<ZoomAttendanceReport, $this>
     */
    public function uploadedZoomAttendanceReports(): HasMany
    {
        return $this->hasMany(ZoomAttendanceReport::class, 'uploaded_by_user_id');
    }

    /**
     * @return HasMany<ZoomAttendanceReportRow, $this>
     */
    public function matchedZoomAttendanceReportRows(): HasMany
    {
        return $this->hasMany(ZoomAttendanceReportRow::class, 'matched_user_id');
    }

    /**
     * @return HasMany<GuidanceLog, $this>
     */
    public function createdGuidanceLogs(): HasMany
    {
        return $this->hasMany(GuidanceLog::class, 'created_by_user_id');
    }

    /**
     * @return HasMany<GuidanceLog, $this>
     */
    public function reviewedGuidanceLogs(): HasMany
    {
        return $this->hasMany(GuidanceLog::class, 'reviewed_by_user_id');
    }

    /**
     * @return HasMany<GuidanceLogComment, $this>
     */
    public function guidanceLogComments(): HasMany
    {
        return $this->hasMany(GuidanceLogComment::class);
    }

    public function assignRole(Role|string $role): void
    {
        $roleModel = $role instanceof Role
            ? $role
            : Role::query()->where('code', $role)->firstOrFail();

        $this->roles()->syncWithoutDetaching([$roleModel->id]);
        $this->unsetRelation('roles');
    }

    public function hasRole(string $role): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('code', $role);
        }

        return $this->roles()->where('code', $role)->exists();
    }

    /**
     * @param array<int, string> $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->whereIn('code', $roles)->isNotEmpty();
        }

        return $this->roles()->whereIn('code', $roles)->exists();
    }

    /**
     * @return array<int, int>
     */
    public function manageableDepartmentIds(): array
    {
        if ($this->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
            return Department::query()
                ->where('is_active', true)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        $departmentIds = collect();

        if ($this->hasRole(UserRoles::ADMIN_DEPARTEMEN)) {
            $departmentIds = $departmentIds->merge($this->activeDepartmentAdminIds());
        }

        if ($this->hasRole(UserRoles::KEPALA_DEPARTEMEN)) {
            $departmentIds = $departmentIds->merge($this->activeDepartmentHeadIds());
        }

        return $departmentIds
            ->unique()
            ->values()
            ->all();
    }

    public function canManageDepartment(Department|int $department): bool
    {
        $departmentId = $department instanceof Department ? $department->id : $department;

        return in_array((int) $departmentId, $this->manageableDepartmentIds(), true);
    }

    public function canAccessDepartment(Department|int $department): bool
    {
        if ($this->canManageDepartment($department)) {
            return true;
        }

        $departmentId = $department instanceof Department ? $department->id : $department;

        return in_array((int) $departmentId, $this->activeLecturerDepartmentIds(), true)
            || in_array((int) $departmentId, $this->activeStudentDepartmentIds(), true);
    }

    /**
     * @return array<int, int>
     */
    private function activeDepartmentAdminIds(): array
    {
        return $this->departmentAdminAssignments()
            ->where('is_active', true)
            ->pluck('department_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * @return array<int, int>
     */
    private function activeDepartmentHeadIds(): array
    {
        $lecturer = $this->lecturer;

        if (! $lecturer) {
            return [];
        }

        return $lecturer->departmentHeadAssignments()
            ->where('is_active', true)
            ->pluck('department_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * @return array<int, int>
     */
    private function activeLecturerDepartmentIds(): array
    {
        $lecturer = $this->lecturer;

        if (! $lecturer || ! $lecturer->is_active) {
            return [];
        }

        return [(int) $lecturer->department_id];
    }

    /**
     * @return array<int, int>
     */
    private function activeStudentDepartmentIds(): array
    {
        $student = $this->student;

        if (! $student || ! $student->is_active || ! $student->department_id) {
            return [];
        }

        return [(int) $student->department_id];
    }
}
