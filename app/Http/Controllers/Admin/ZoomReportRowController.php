<?php

namespace App\Http\Controllers\Admin;

use App\Actions\IgnoreZoomAttendanceRow;
use App\Actions\ManuallyMatchZoomAttendanceRow;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ZoomAttendanceReport;
use App\Models\ZoomAttendanceReportRow;
use App\Support\UserRoles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ZoomReportRowController extends Controller
{
    public function match(Request $request, ZoomAttendanceReportRow $row, ManuallyMatchZoomAttendanceRow $action): RedirectResponse
    {
        $row->load('event');
        Gate::authorize('manageRow', [ZoomAttendanceReport::class, $row]);

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $user = User::query()->findOrFail($validated['user_id']);

        if (! $request->user()->hasRole(UserRoles::SUPER_ADMIN_FAKULTAS)
            && ! $user->canAccessDepartment($row->event->department_id)) {
            abort(403);
        }

        $action->handle($row, $user, $request->user(), $validated['notes'] ?? null);

        return redirect()->route('admin.events.zoom-report.show', $row->event)
            ->with('status', 'Zoom report row matched.');
    }

    public function ignore(Request $request, ZoomAttendanceReportRow $row, IgnoreZoomAttendanceRow $action): RedirectResponse
    {
        $row->load('event');
        Gate::authorize('manageRow', [ZoomAttendanceReport::class, $row]);

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $action->handle($row, $request->user(), $validated['notes'] ?? null);

        return redirect()->route('admin.events.zoom-report.show', $row->event)
            ->with('status', 'Zoom report row ignored.');
    }
}
