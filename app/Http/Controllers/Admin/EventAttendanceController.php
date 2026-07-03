<?php

namespace App\Http\Controllers\Admin;

use App\Actions\CreateAttendanceSession;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Event;
use App\Support\AttendanceRecordStatuses;
use App\Support\EventModes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EventAttendanceController extends Controller
{
    public function show(Event $event): Response
    {
        Gate::authorize('create', [AttendanceSession::class, $event]);

        $event->load('department');
        $sessions = $event->attendanceSessions()
            ->with(['records.user:id,name,email', 'records.student:id,name,student_number'])
            ->latest()
            ->get();
        $currentSession = $sessions->first();

        return Inertia::render('Admin/Events/Attendance', [
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'department' => $event->department?->name,
                'status' => $event->status,
                'mode' => $event->mode,
                'location' => $event->location,
                'starts_at' => $event->starts_at?->toISOString(),
                'zoom_report_url' => in_array($event->mode, [EventModes::ONLINE, EventModes::HYBRID], true)
                    ? route('admin.events.zoom-report.show', $event)
                    : null,
            ],
            'currentSession' => $currentSession ? $this->sessionPayload($currentSession) : null,
            'recordStatuses' => AttendanceRecordStatuses::reviewValues(),
        ]);
    }

    public function store(Request $request, Event $event, CreateAttendanceSession $action): RedirectResponse
    {
        Gate::authorize('create', [AttendanceSession::class, $event]);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'opens_at' => ['nullable', 'date'],
            'closes_at' => ['nullable', 'date', 'after_or_equal:opens_at'],
            'require_location' => ['nullable', 'boolean'],
            'require_ip' => ['nullable', 'boolean'],
            'allowed_ip_ranges' => ['nullable'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'radius_meters' => ['nullable', 'integer', 'min:1'],
        ]);
        $validated['allowed_ip_ranges'] = $this->normalizeIpRanges($validated['allowed_ip_ranges'] ?? null);

        $action->handle($event, $request->user(), $validated);

        return redirect()->route('admin.events.attendance.show', $event)
            ->with('status', 'Attendance session created.');
    }

    /**
     * @return array<string, mixed>
     */
    private function sessionPayload(AttendanceSession $session): array
    {
        $session->loadMissing(['records.user:id,name,email', 'records.student:id,name,student_number']);

        return [
            'id' => $session->id,
            'title' => $session->title,
            'status' => $session->status,
            'opens_at' => $session->opens_at?->toISOString(),
            'closes_at' => $session->closes_at?->toISOString(),
            'token' => $session->token,
            'token_expires_at' => $session->token_expires_at?->toISOString(),
            'require_location' => $session->require_location,
            'require_ip' => $session->require_ip,
            'allowed_ip_ranges' => $session->allowed_ip_ranges,
            'latitude' => $session->latitude,
            'longitude' => $session->longitude,
            'radius_meters' => $session->radius_meters,
            'attendance_url' => route('events.attendance.show', $session->event_id),
            'records' => $session->records
                ->sortByDesc('check_in_at')
                ->values()
                ->map(fn (AttendanceRecord $record) => [
                    'id' => $record->id,
                    'user' => $record->user?->name,
                    'student' => $record->student?->name,
                    'check_in_at' => $record->check_in_at?->toISOString(),
                    'check_out_at' => $record->check_out_at?->toISOString(),
                    'check_in_ip' => $record->check_in_ip,
                    'location_valid' => $record->location_valid,
                    'ip_valid' => $record->ip_valid,
                    'validation_notes' => $record->validation_notes,
                    'status' => $record->status,
                    'review_notes' => $record->review_notes,
                ]),
        ];
    }

    /**
     * @return array<int, string>|null
     */
    private function normalizeIpRanges(mixed $value): ?array
    {
        if (is_array($value)) {
            return array_values(array_filter($value, fn ($range) => is_string($range) && $range !== ''));
        }

        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        return preg_split('/[\s,]+/', trim($value)) ?: null;
    }
}
