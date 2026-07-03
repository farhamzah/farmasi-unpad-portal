<?php

namespace App\Http\Controllers\Admin;

use App\Actions\RotateAttendanceToken;
use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use App\Support\AttendanceSessionStatuses;
use App\Support\EventStatuses;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class AttendanceSessionController extends Controller
{
    public function open(AttendanceSession $session): RedirectResponse
    {
        $session->load('event');
        Gate::authorize('manage', $session);

        if (! in_array($session->event->status, [EventStatuses::APPROVED, EventStatuses::PUBLISHED], true)) {
            throw ValidationException::withMessages([
                'attendance_session' => 'Attendance can only be opened for approved or published events.',
            ]);
        }

        $session->forceFill(['status' => AttendanceSessionStatuses::OPEN])->save();

        return redirect()->route('admin.events.attendance.show', $session->event)
            ->with('status', 'Attendance session opened.');
    }

    public function close(AttendanceSession $session): RedirectResponse
    {
        $session->load('event');
        Gate::authorize('manage', $session);

        $session->forceFill(['status' => AttendanceSessionStatuses::CLOSED])->save();

        return redirect()->route('admin.events.attendance.show', $session->event)
            ->with('status', 'Attendance session closed.');
    }

    public function rotateToken(AttendanceSession $session, RotateAttendanceToken $action): RedirectResponse
    {
        $session->load('event');
        Gate::authorize('manage', $session);

        $action->handle($session);

        return redirect()->route('admin.events.attendance.show', $session->event)
            ->with('status', 'Attendance token rotated.');
    }
}
