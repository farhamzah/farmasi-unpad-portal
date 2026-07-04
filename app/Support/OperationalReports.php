<?php

namespace App\Support;

use App\Models\AttendanceRecord;
use App\Models\Department;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\GuidanceLog;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\User;
use App\Models\ZoomAttendanceReportRow;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class OperationalReports
{
    /**
     * @return Collection<int, Department>
     */
    public static function departmentsFor(User $user): Collection
    {
        $query = Department::query()->where('is_active', true)->orderBy('name');

        if (! $user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
            $query->whereIn('id', $user->manageableDepartmentIds());
        }

        return $query->get();
    }

    /**
     * @param array<string, mixed> $filters
     */
    public static function departmentFilter(User $user, array $filters): ?int
    {
        $departmentId = self::filled($filters['department_id'] ?? null)
            ? (int) $filters['department_id']
            : null;

        if ($departmentId === null) {
            return null;
        }

        if ($user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
            return $departmentId;
        }

        abort_unless(in_array($departmentId, $user->manageableDepartmentIds(), true), 403);

        return $departmentId;
    }

    /**
     * @param Builder<Event> $query
     */
    public static function scopeEventDepartments(Builder $query, User $user, ?int $departmentId = null): void
    {
        if ($departmentId !== null) {
            $query->where('department_id', $departmentId);

            return;
        }

        if (! $user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
            $query->whereIn('department_id', $user->manageableDepartmentIds());
        }
    }

    /**
     * @param array<string, mixed> $filters
     * @return Builder<Event>
     */
    public static function eventQuery(User $user, array $filters): Builder
    {
        $departmentId = self::departmentFilter($user, $filters);

        $query = Event::query()
            ->with('department')
            ->withCount('registrations');

        self::scopeEventDepartments($query, $user, $departmentId);

        return $query
            ->when(self::filled($filters['status'] ?? null), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(self::filled($filters['date_from'] ?? null), fn (Builder $query) => $query->whereDate('starts_at', '>=', $filters['date_from']))
            ->when(self::filled($filters['date_to'] ?? null), fn (Builder $query) => $query->whereDate('starts_at', '<=', $filters['date_to']))
            ->latest('starts_at');
    }

    /**
     * @param array<string, mixed> $filters
     * @return Builder<EventRegistration>
     */
    public static function registrationQuery(User $user, array $filters): Builder
    {
        $departmentId = self::departmentFilter($user, $filters);

        return EventRegistration::query()
            ->with(['event.department', 'student', 'primarySupervisor'])
            ->whereHas('event', function (Builder $query) use ($user, $departmentId): void {
                self::scopeEventDepartments($query, $user, $departmentId);
            })
            ->when(self::filled($filters['event_id'] ?? null), fn (Builder $query) => $query->where('event_id', (int) $filters['event_id']))
            ->when(self::filled($filters['status'] ?? null), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(self::filled($filters['date_from'] ?? null), fn (Builder $query) => $query->whereDate('submitted_at', '>=', $filters['date_from']))
            ->when(self::filled($filters['date_to'] ?? null), fn (Builder $query) => $query->whereDate('submitted_at', '<=', $filters['date_to']))
            ->latest('submitted_at');
    }

    /**
     * @param array<string, mixed> $filters
     * @return Builder<AttendanceRecord>
     */
    public static function attendanceQuery(User $user, array $filters): Builder
    {
        $departmentId = self::departmentFilter($user, $filters);

        return AttendanceRecord::query()
            ->with(['event.department', 'user', 'student'])
            ->whereHas('event', function (Builder $query) use ($user, $departmentId): void {
                self::scopeEventDepartments($query, $user, $departmentId);
            })
            ->when(self::filled($filters['event_id'] ?? null), fn (Builder $query) => $query->where('event_id', (int) $filters['event_id']))
            ->when(self::filled($filters['status'] ?? null), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(self::filled($filters['date_from'] ?? null), fn (Builder $query) => $query->whereDate('check_in_at', '>=', $filters['date_from']))
            ->when(self::filled($filters['date_to'] ?? null), fn (Builder $query) => $query->whereDate('check_in_at', '<=', $filters['date_to']))
            ->latest('check_in_at');
    }

    /**
     * @param array<string, mixed> $filters
     * @return Builder<ZoomAttendanceReportRow>
     */
    public static function zoomAttendanceQuery(User $user, array $filters): Builder
    {
        $departmentId = self::departmentFilter($user, $filters);

        return ZoomAttendanceReportRow::query()
            ->with(['event.department', 'attendanceRecord'])
            ->whereHas('event', function (Builder $query) use ($user, $departmentId): void {
                self::scopeEventDepartments($query, $user, $departmentId);
            })
            ->when(self::filled($filters['event_id'] ?? null), fn (Builder $query) => $query->where('event_id', (int) $filters['event_id']))
            ->when(self::filled($filters['match_status'] ?? null), fn (Builder $query) => $query->where('match_status', $filters['match_status']))
            ->latest('id');
    }

    /**
     * @param array<string, mixed> $filters
     * @return Builder<GuidanceLog>
     */
    public static function guidanceLogQuery(User $user, array $filters): Builder
    {
        $departmentId = self::departmentFilter($user, $filters);

        return GuidanceLog::query()
            ->with(['student.department', 'student.primarySupervisorAssignment.lecturer'])
            ->whereHas('student', function (Builder $query) use ($user, $departmentId): void {
                if ($departmentId !== null) {
                    $query->where('department_id', $departmentId);

                    return;
                }

                if (! $user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
                    $query->whereIn('department_id', $user->manageableDepartmentIds());
                }
            })
            ->when(self::filled($filters['student_id'] ?? null), fn (Builder $query) => $query->where('student_id', (int) $filters['student_id']))
            ->when(self::filled($filters['supervisor_id'] ?? null), function (Builder $query) use ($filters): void {
                $query->whereHas('student.primarySupervisorAssignment', fn (Builder $query) => $query->where('lecturer_id', (int) $filters['supervisor_id']));
            })
            ->when(self::filled($filters['status'] ?? null), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(self::filled($filters['date_from'] ?? null), fn (Builder $query) => $query->whereDate('meeting_date', '>=', $filters['date_from']))
            ->when(self::filled($filters['date_to'] ?? null), fn (Builder $query) => $query->whereDate('meeting_date', '<=', $filters['date_to']))
            ->latest('meeting_date');
    }

    /**
     * @return array<string, int>
     */
    public static function summary(User $user): array
    {
        $totalEventsQuery = Event::query();
        $publishedEventsQuery = Event::query();

        self::scopeEventDepartments($totalEventsQuery, $user);
        self::scopeEventDepartments($publishedEventsQuery, $user);

        return [
            'totalEvents' => $totalEventsQuery->count(),
            'publishedEvents' => $publishedEventsQuery->where('status', EventStatuses::PUBLISHED)->count(),
            'registrationsPendingSupervisor' => self::registrationQuery($user, [])->where('status', EventRegistrationStatuses::SUBMITTED)->count(),
            'registrationsPendingDepartmentHead' => self::registrationQuery($user, [])->where('status', EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW)->count(),
            'attendanceNeedsReview' => self::attendanceQuery($user, [])->where('status', AttendanceRecordStatuses::NEEDS_REVIEW)->count(),
            'guidanceSubmitted' => self::guidanceLogQuery($user, [])->where('status', GuidanceLogStatuses::SUBMITTED)->count(),
            'guidanceRevisionRequested' => self::guidanceLogQuery($user, [])->where('status', GuidanceLogStatuses::REVISION_REQUESTED)->count(),
        ];
    }

    /**
     * @return Collection<int, array{id: int, name: string}>
     */
    public static function eventOptions(User $user): Collection
    {
        $query = Event::query()->select(['id', 'department_id', 'title'])->orderBy('starts_at', 'desc');
        self::scopeEventDepartments($query, $user);

        return $query->get()->map(fn (Event $event) => [
            'id' => $event->id,
            'name' => $event->title,
        ]);
    }

    /**
     * @return Collection<int, array{id: int, name: string}>
     */
    public static function studentOptions(User $user): Collection
    {
        $query = Student::query()->select(['id', 'department_id', 'student_number', 'name'])->orderBy('name');

        if (! $user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
            $query->whereIn('department_id', $user->manageableDepartmentIds());
        }

        return $query->get()->map(fn (Student $student) => [
            'id' => $student->id,
            'name' => "{$student->student_number} - {$student->name}",
        ]);
    }

    /**
     * @return Collection<int, array{id: int, name: string}>
     */
    public static function supervisorOptions(User $user): Collection
    {
        $query = Lecturer::query()->select(['id', 'department_id', 'name'])->orderBy('name');

        if (! $user->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)) {
            $query->whereIn('department_id', $user->manageableDepartmentIds());
        }

        return $query->get()->map(fn (Lecturer $lecturer) => [
            'id' => $lecturer->id,
            'name' => $lecturer->name,
        ]);
    }

    private static function filled(mixed $value): bool
    {
        return $value !== null && $value !== '';
    }
}
