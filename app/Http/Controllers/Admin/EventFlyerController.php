<?php

namespace App\Http\Controllers\Admin;

use App\Actions\GenerateEventFlyer;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Flyer;
use App\Models\FlyerTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EventFlyerController extends Controller
{
    public function show(Event $event): Response
    {
        Gate::authorize('create', [Flyer::class, $event]);

        $event->load(['department', 'registrations.student', 'registrations.primarySupervisor']);

        $latestFlyer = $event->flyers()
            ->with('template:id,name,code')
            ->latest('generated_at')
            ->latest()
            ->first();

        return Inertia::render('Admin/Events/Flyer', [
            'event' => $this->eventPayload($event),
            'templates' => FlyerTemplate::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
            'latestFlyer' => $latestFlyer ? $this->flyerPayload($latestFlyer) : null,
            'flyerHistory' => $event->flyers()
                ->latest('generated_at')
                ->limit(5)
                ->get()
                ->map(fn (Flyer $flyer) => $this->flyerPayload($flyer)),
        ]);
    }

    public function generate(Request $request, Event $event, GenerateEventFlyer $action): RedirectResponse
    {
        Gate::authorize('create', [Flyer::class, $event]);

        $validated = $request->validate([
            'flyer_template_id' => ['nullable', 'integer', 'exists:flyer_templates,id'],
        ]);

        $template = null;

        if (! empty($validated['flyer_template_id'])) {
            $template = FlyerTemplate::query()
                ->where('is_active', true)
                ->findOrFail($validated['flyer_template_id']);
        }

        $action->handle($event, $request->user(), $template);

        return redirect()->route('admin.events.flyer.show', $event)
            ->with('status', 'Flyer generated.');
    }

    /**
     * @return array<string, mixed>
     */
    private function eventPayload(Event $event): array
    {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'description' => $event->description,
            'department' => $event->department?->name,
            'event_type' => $event->event_type,
            'schedule_type' => $event->schedule_type,
            'mode' => $event->mode,
            'location' => $event->location,
            'starts_at' => $event->starts_at?->toISOString(),
            'ends_at' => $event->ends_at?->toISOString(),
            'status' => $event->status,
            'registration' => [
                'submitted_count' => $event->registrations->count(),
                'presenter_quota' => $event->presenter_quota,
                'participant_quota' => $event->participant_quota,
                'presenters' => $event->registrations
                    ->values()
                    ->map(fn ($registration) => [
                        'student_name' => $registration->student?->name,
                        'presentation_title' => $registration->title,
                        'primary_supervisor' => $registration->primarySupervisor?->name,
                        'status' => $registration->status,
                    ]),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function flyerPayload(Flyer $flyer): array
    {
        return [
            'id' => $flyer->id,
            'title' => $flyer->title,
            'status' => $flyer->status,
            'content_snapshot' => $flyer->content_snapshot,
            'template' => $flyer->template
                ? ['id' => $flyer->template->id, 'name' => $flyer->template->name, 'code' => $flyer->template->code]
                : null,
            'generated_at' => $flyer->generated_at?->toISOString(),
        ];
    }
}
