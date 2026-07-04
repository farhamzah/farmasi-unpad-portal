<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\OperationalReports;
use App\Support\ReportCsv;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function events(Request $request): StreamedResponse
    {
        $headers = [
            'event_id',
            'title',
            'department',
            'event_type',
            'schedule_type',
            'mode',
            'status',
            'starts_at',
            'ends_at',
            'registration_count',
        ];

        $rows = OperationalReports::eventQuery($request->user(), $this->filters($request))
            ->get()
            ->map(fn ($event) => [
                $event->id,
                $event->title,
                $event->department?->name,
                $event->event_type,
                $event->schedule_type,
                $event->mode,
                $event->status,
                $event->starts_at,
                $event->ends_at,
                $event->registrations_count,
            ]);

        return ReportCsv::download('events-report.csv', $headers, $rows);
    }

    public function registrations(Request $request): StreamedResponse
    {
        $headers = [
            'registration_id',
            'event_title',
            'department',
            'student_number',
            'student_name',
            'degree_level',
            'presentation_title',
            'primary_supervisor',
            'status',
            'submitted_at',
        ];

        $rows = OperationalReports::registrationQuery($request->user(), $this->filters($request))
            ->get()
            ->map(fn ($registration) => [
                $registration->id,
                $registration->event?->title,
                $registration->event?->department?->name,
                $registration->student?->student_number,
                $registration->student?->name,
                $registration->student?->degree_level,
                $registration->title,
                $registration->primarySupervisor?->name,
                $registration->status,
                $registration->submitted_at,
            ]);

        return ReportCsv::download('registrations-report.csv', $headers, $rows);
    }

    public function attendance(Request $request): StreamedResponse
    {
        $headers = [
            'attendance_record_id',
            'event_title',
            'department',
            'user_name',
            'student_number',
            'check_in_at',
            'check_out_at',
            'status',
            'location_valid',
            'ip_valid',
        ];

        $rows = OperationalReports::attendanceQuery($request->user(), $this->filters($request))
            ->get()
            ->map(fn ($record) => [
                $record->id,
                $record->event?->title,
                $record->event?->department?->name,
                $record->user?->name,
                $record->student?->student_number,
                $record->check_in_at,
                $record->check_out_at,
                $record->status,
                $record->location_valid,
                $record->ip_valid,
            ]);

        return ReportCsv::download('attendance-report.csv', $headers, $rows);
    }

    public function zoomAttendance(Request $request): StreamedResponse
    {
        $headers = [
            'report_row_id',
            'event_title',
            'department',
            'name',
            'email',
            'duration_minutes',
            'match_status',
            'attendance_record_status',
        ];

        $rows = OperationalReports::zoomAttendanceQuery($request->user(), $this->filters($request))
            ->get()
            ->map(fn ($row) => [
                $row->id,
                $row->event?->title,
                $row->event?->department?->name,
                $row->name,
                $row->email,
                $row->duration_minutes,
                $row->match_status,
                $row->attendanceRecord?->status,
            ]);

        return ReportCsv::download('zoom-attendance-report.csv', $headers, $rows);
    }

    public function guidanceLogs(Request $request): StreamedResponse
    {
        $headers = [
            'guidance_log_id',
            'student_number',
            'student_name',
            'department',
            'degree_level',
            'topic',
            'meeting_date',
            'meeting_mode',
            'deadline',
            'status',
            'reviewed_at',
        ];

        $rows = OperationalReports::guidanceLogQuery($request->user(), $this->filters($request))
            ->get()
            ->map(fn ($log) => [
                $log->id,
                $log->student?->student_number,
                $log->student?->name,
                $log->student?->department?->name,
                $log->student?->degree_level,
                $log->topic,
                $log->meeting_date,
                $log->meeting_mode,
                $log->deadline,
                $log->status,
                $log->reviewed_at,
            ]);

        return ReportCsv::download('guidance-logs-report.csv', $headers, $rows);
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
}
