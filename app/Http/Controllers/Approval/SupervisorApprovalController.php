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

class SupervisorApprovalController extends Controller
{
    public function index(Request $request): Response
    {
        $lecturerId = $request->user()->lecturer?->id;

        $registrations = EventRegistration::query()
            ->with(['event.department', 'student'])
            ->where('primary_supervisor_id', $lecturerId)
            ->where('status', EventRegistrationStatuses::SUBMITTED)
            ->latest('submitted_at')
            ->get()
            ->map(fn (EventRegistration $registration) => $this->summary($registration));

        return Inertia::render('Approvals/Supervisor', [
            'registrations' => $registrations,
        ]);
    }

    public function store(
        RegistrationApprovalRequest $request,
        EventRegistration $registration,
        DecideEventRegistrationApproval $action,
    ): RedirectResponse {
        Gate::authorize('approveAsSupervisor', $registration);

        $action->asSupervisor(
            registration: $registration,
            approver: $request->user(),
            decision: $request->validated('decision'),
            comments: $request->validated('comments'),
        );

        return redirect()->route('approvals.supervisor.index')
            ->with('status', 'Supervisor decision recorded.');
    }

    /**
     * @return array<string, mixed>
     */
    private function summary(EventRegistration $registration): array
    {
        return [
            'id' => $registration->id,
            'title' => $registration->title,
            'student' => $registration->student?->name,
            'event' => $registration->event?->title,
            'department' => $registration->event?->department?->name,
            'status' => $registration->status,
            'submitted_at' => $registration->submitted_at?->toISOString(),
        ];
    }
}
