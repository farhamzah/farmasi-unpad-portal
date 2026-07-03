<?php

namespace App\Http\Controllers\Admin;

use App\Actions\ProcessZoomAttendanceReport;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\ZoomAttendanceReport;
use App\Models\ZoomAttendanceReportRow;
use App\Support\ZoomAttendanceDuration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EventZoomReportController extends Controller
{
    public function show(Event $event): Response
    {
        Gate::authorize('upload', [ZoomAttendanceReport::class, $event]);

        $event->load('department');
        $latestReport = $event->zoomAttendanceReports()
            ->with([
                'rows.matchedUser:id,name,email',
                'rows.matchedStudent:id,name,student_number',
                'rows.attendanceRecord:id,status,validation_notes',
            ])
            ->latest()
            ->first();

        return Inertia::render('Admin/Events/ZoomReport', [
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'department' => $event->department?->name,
                'mode' => $event->mode,
                'starts_at' => $event->starts_at?->toISOString(),
                'ends_at' => $event->ends_at?->toISOString(),
                'duration_threshold_minutes' => ZoomAttendanceDuration::thresholdMinutes($event),
                'attendance_url' => route('admin.events.attendance.show', $event),
            ],
            'latestReport' => $latestReport ? $this->reportPayload($latestReport) : null,
            'matchableUsers' => $this->matchableUsers($event),
        ]);
    }

    public function store(Request $request, Event $event, ProcessZoomAttendanceReport $action): RedirectResponse
    {
        Gate::authorize('upload', [ZoomAttendanceReport::class, $event]);

        $validated = $request->validate([
            'report' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $action->handle($event, $request->user(), $validated['report']);

        return redirect()->route('admin.events.zoom-report.show', $event)
            ->with('status', 'Zoom report processed.');
    }

    /**
     * @return array<string, mixed>
     */
    private function reportPayload(ZoomAttendanceReport $report): array
    {
        return [
            'id' => $report->id,
            'original_filename' => $report->original_filename,
            'status' => $report->status,
            'total_rows' => $report->total_rows,
            'matched_rows' => $report->matched_rows,
            'unmatched_rows' => $report->unmatched_rows,
            'processed_at' => $report->processed_at?->toISOString(),
            'error_message' => $report->error_message,
            'rows' => $report->rows
                ->sortByDesc('created_at')
                ->values()
                ->map(fn (ZoomAttendanceReportRow $row) => [
                    'id' => $row->id,
                    'name' => $row->name,
                    'email' => $row->email,
                    'join_time' => $row->join_time?->toISOString(),
                    'leave_time' => $row->leave_time?->toISOString(),
                    'duration_minutes' => $row->duration_minutes,
                    'match_status' => $row->match_status,
                    'matched_user' => $row->matchedUser?->name,
                    'matched_student' => $row->matchedStudent?->name,
                    'attendance_record_status' => $row->attendanceRecord?->status,
                    'attendance_record_notes' => $row->attendanceRecord?->validation_notes,
                ]),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function matchableUsers(Event $event): array
    {
        return User::query()
            ->whereHas('student', fn ($query) => $query->where('department_id', $event->department_id))
            ->orWhereHas('lecturer', fn ($query) => $query->where('department_id', $event->department_id))
            ->orderBy('name')
            ->get(['id', 'name', 'email'])
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ])
            ->values()
            ->all();
    }
}
