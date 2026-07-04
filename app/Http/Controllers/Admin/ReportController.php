<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AttendanceRecordStatuses;
use App\Support\EventRegistrationStatuses;
use App\Support\EventStatuses;
use App\Support\GuidanceLogStatuses;
use App\Support\OperationalReports;
use App\Support\ZoomReportRowMatchStatuses;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Admin/Reports/Index', [
            'summary' => OperationalReports::summary($request->user()),
            'departments' => $this->departments($request),
        ]);
    }

    public function events(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('Admin/Reports/Events', [
            'filters' => $filters,
            'departments' => $this->departments($request),
            'statuses' => EventStatuses::values(),
            'events' => OperationalReports::eventQuery($request->user(), $filters)
                ->limit(100)
                ->get()
                ->map(fn ($event) => [
                    'id' => $event->id,
                    'title' => $event->title,
                    'department' => $event->department?->name,
                    'event_type' => $event->event_type,
                    'schedule_type' => $event->schedule_type,
                    'mode' => $event->mode,
                    'status' => $event->status,
                    'starts_at' => $event->starts_at?->toDateTimeString(),
                    'ends_at' => $event->ends_at?->toDateTimeString(),
                    'registration_count' => $event->registrations_count,
                ]),
        ]);
    }

    public function registrations(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('Admin/Reports/Registrations', [
            'filters' => $filters,
            'departments' => $this->departments($request),
            'eventOptions' => OperationalReports::eventOptions($request->user()),
            'statuses' => EventRegistrationStatuses::values(),
            'registrations' => OperationalReports::registrationQuery($request->user(), $filters)
                ->limit(100)
                ->get()
                ->map(fn ($registration) => [
                    'id' => $registration->id,
                    'event_title' => $registration->event?->title,
                    'department' => $registration->event?->department?->name,
                    'student_number' => $registration->student?->student_number,
                    'student_name' => $registration->student?->name,
                    'degree_level' => $registration->student?->degree_level,
                    'presentation_title' => $registration->title,
                    'primary_supervisor' => $registration->primarySupervisor?->name,
                    'status' => $registration->status,
                    'submitted_at' => $registration->submitted_at?->toDateTimeString(),
                ]),
        ]);
    }

    public function attendance(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('Admin/Reports/Attendance', [
            'filters' => $filters,
            'departments' => $this->departments($request),
            'eventOptions' => OperationalReports::eventOptions($request->user()),
            'statuses' => AttendanceRecordStatuses::values(),
            'records' => OperationalReports::attendanceQuery($request->user(), $filters)
                ->limit(100)
                ->get()
                ->map(fn ($record) => [
                    'id' => $record->id,
                    'event_title' => $record->event?->title,
                    'department' => $record->event?->department?->name,
                    'user_name' => $record->user?->name,
                    'student_number' => $record->student?->student_number,
                    'check_in_at' => $record->check_in_at?->toDateTimeString(),
                    'check_out_at' => $record->check_out_at?->toDateTimeString(),
                    'status' => $record->status,
                    'location_valid' => $record->location_valid,
                    'ip_valid' => $record->ip_valid,
                ]),
        ]);
    }

    public function zoomAttendance(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('Admin/Reports/ZoomAttendance', [
            'filters' => $filters,
            'departments' => $this->departments($request),
            'eventOptions' => OperationalReports::eventOptions($request->user()),
            'matchStatuses' => ZoomReportRowMatchStatuses::values(),
            'rows' => OperationalReports::zoomAttendanceQuery($request->user(), $filters)
                ->limit(100)
                ->get()
                ->map(fn ($row) => [
                    'id' => $row->id,
                    'event_title' => $row->event?->title,
                    'department' => $row->event?->department?->name,
                    'name' => $row->name,
                    'email' => $row->email,
                    'duration_minutes' => $row->duration_minutes,
                    'match_status' => $row->match_status,
                    'attendance_record_status' => $row->attendanceRecord?->status,
                ]),
        ]);
    }

    public function guidanceLogs(Request $request): Response
    {
        $filters = $this->filters($request);

        return Inertia::render('Admin/Reports/GuidanceLogs', [
            'filters' => $filters,
            'departments' => $this->departments($request),
            'studentOptions' => OperationalReports::studentOptions($request->user()),
            'supervisorOptions' => OperationalReports::supervisorOptions($request->user()),
            'statuses' => GuidanceLogStatuses::values(),
            'logs' => OperationalReports::guidanceLogQuery($request->user(), $filters)
                ->limit(100)
                ->get()
                ->map(fn ($log) => [
                    'id' => $log->id,
                    'student_number' => $log->student?->student_number,
                    'student_name' => $log->student?->name,
                    'department' => $log->student?->department?->name,
                    'degree_level' => $log->student?->degree_level,
                    'topic' => $log->topic,
                    'meeting_date' => $log->meeting_date?->toDateString(),
                    'meeting_mode' => $log->meeting_mode,
                    'primary_supervisor' => $log->student?->primarySupervisorAssignment?->lecturer?->name,
                    'deadline' => $log->deadline?->toDateString(),
                    'status' => $log->status,
                    'reviewed_at' => $log->reviewed_at?->toDateTimeString(),
                ]),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        return $request->only([
            'department_id',
            'event_id',
            'status',
            'match_status',
            'student_id',
            'supervisor_id',
            'date_from',
            'date_to',
        ]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Models\Department>
     */
    private function departments(Request $request): \Illuminate\Support\Collection
    {
        return OperationalReports::departmentsFor($request->user())
            ->map(fn ($department) => [
                'id' => $department->id,
                'name' => $department->name,
            ]);
    }
}
