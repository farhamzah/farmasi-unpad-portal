<?php

namespace App\Http\Controllers\Approval;

use App\Actions\DecideEventRegistrationApproval;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationApprovalRequest;
use App\Models\EventRegistration;
use App\Support\EventRegistrationStatuses;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DepartmentHeadApprovalController extends Controller
{
    public function index(Request $request): Response
    {
        $departmentIds = $request->user()->manageableDepartmentIds();

        $registrations = EventRegistration::query()
            ->with(['event.department', 'student'])
            ->whereHas('event', fn ($query) => $query->whereIn('department_id', $departmentIds))
            ->where('status', EventRegistrationStatuses::DEPARTMENT_HEAD_REVIEW)
            ->latest('submitted_at')
            ->get()
            ->map(fn (EventRegistration $registration) => [
                'id' => $registration->id,
                'title' => $registration->title,
                'student' => $registration->student?->name,
                'event' => $registration->event?->title,
                'department' => $registration->event?->department?->name,
                'status' => $registration->status,
                'submitted_at' => $registration->submitted_at?->toISOString(),
            ]);

        return Inertia::render('Approvals/DepartmentHead', [
            'registrations' => $registrations,
        ]);
    }

    public function store(
        RegistrationApprovalRequest $request,
        EventRegistration $registration,
        DecideEventRegistrationApproval $action,
    ): RedirectResponse {
        Gate::authorize('approveAsDepartmentHead', $registration);

        $action->asDepartmentHead(
            registration: $registration,
            approver: $request->user(),
            decision: $request->validated('decision'),
            comments: $request->validated('comments'),
        );

        return redirect()->route('approvals.department-head.index')
            ->with('status', 'Department head decision recorded.');
    }
}
