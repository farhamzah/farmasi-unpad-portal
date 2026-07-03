<?php

namespace App\Http\Controllers\Admin;

use App\Actions\ReviewAttendanceRecord;
use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Support\AttendanceRecordStatuses;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class AttendanceRecordReviewController extends Controller
{
    public function store(Request $request, AttendanceRecord $record, ReviewAttendanceRecord $action): RedirectResponse
    {
        $record->load('event');
        Gate::authorize('review', $record);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(AttendanceRecordStatuses::reviewValues())],
            'review_notes' => ['required', 'string', 'max:1000'],
        ]);

        $action->handle($record, $request->user(), $validated['status'], $validated['review_notes']);

        return redirect()->route('admin.events.attendance.show', $record->event)
            ->with('status', 'Attendance record reviewed.');
    }
}
