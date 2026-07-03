<?php

namespace App\Http\Controllers;

use App\Actions\CheckInAttendance;
use App\Actions\CheckOutAttendance;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EventAttendanceController extends Controller
{
    public function show(Request $request, Event $event): Response
    {
        Gate::authorize('view', $event);

        $event->load('department');
        $session = $event->attendanceSessions()
            ->latest()
            ->first();
        $record = $session
            ? $session->records()->where('user_id', $request->user()->id)->first()
            : null;

        return Inertia::render('Events/Attendance', [
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'department' => $event->department?->name,
                'status' => $event->status,
                'mode' => $event->mode,
                'location' => $event->location,
                'starts_at' => $event->starts_at?->toISOString(),
            ],
            'session' => $session ? [
                'id' => $session->id,
                'title' => $session->title,
                'status' => $session->status,
                'opens_at' => $session->opens_at?->toISOString(),
                'closes_at' => $session->closes_at?->toISOString(),
                'require_location' => $session->require_location,
                'require_ip' => $session->require_ip,
                'token_expires_at' => $session->token_expires_at?->toISOString(),
            ] : null,
            'record' => $record ? $this->recordPayload($record) : null,
        ]);
    }

    public function checkIn(Request $request, AttendanceSession $session, CheckInAttendance $action): RedirectResponse
    {
        $session->load('event');
        Gate::authorize('checkIn', $session);

        $validated = $request->validate([
            'token' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $action->handle($session, $request->user(), $validated, $request->ip());

        return redirect()->route('events.attendance.show', $session->event)
            ->with('status', 'Check-in recorded.');
    }

    public function checkOut(Request $request, AttendanceSession $session, CheckOutAttendance $action): RedirectResponse
    {
        $session->load('event');
        Gate::authorize('checkIn', $session);

        $validated = $request->validate([
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $action->handle($session, $request->user(), $validated, $request->ip());

        return redirect()->route('events.attendance.show', $session->event)
            ->with('status', 'Check-out recorded.');
    }

    /**
     * @return array<string, mixed>
     */
    private function recordPayload(AttendanceRecord $record): array
    {
        return [
            'id' => $record->id,
            'check_in_at' => $record->check_in_at?->toISOString(),
            'check_out_at' => $record->check_out_at?->toISOString(),
            'location_valid' => $record->location_valid,
            'ip_valid' => $record->ip_valid,
            'validation_notes' => $record->validation_notes,
            'status' => $record->status,
        ];
    }
}
