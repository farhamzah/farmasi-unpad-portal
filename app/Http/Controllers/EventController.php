<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Support\EventStatuses;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(): Response
    {
        $events = Event::query()
            ->with('department')
            ->where('status', EventStatuses::PUBLISHED)
            ->orderBy('starts_at')
            ->get()
            ->map(fn (Event $event) => $this->eventSummary($event));

        return Inertia::render('Events/Index', [
            'events' => $events,
        ]);
    }

    public function show(Event $event): Response
    {
        Gate::authorize('view', $event);

        $event->load('department');

        return Inertia::render('Events/Show', [
            'event' => [
                ...$this->eventSummary($event),
                'description' => $event->description,
                'location' => $event->location,
                'zoom_link' => $event->zoom_link,
                'registration_opens_at' => $event->registration_opens_at?->toISOString(),
                'registration_closes_at' => $event->registration_closes_at?->toISOString(),
                'accepts_registrations' => $event->acceptsRegistrations(),
                'attendance_url' => route('events.attendance.show', $event),
            ],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function eventSummary(Event $event): array
    {
        return [
            'id' => $event->id,
            'title' => $event->title,
            'slug' => $event->slug,
            'department' => $event->department?->name,
            'event_type' => $event->event_type,
            'schedule_type' => $event->schedule_type,
            'mode' => $event->mode,
            'status' => $event->status,
            'starts_at' => $event->starts_at?->toISOString(),
            'ends_at' => $event->ends_at?->toISOString(),
        ];
    }
}
