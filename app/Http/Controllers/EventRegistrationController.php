<?php

namespace App\Http\Controllers;

use App\Actions\CreateEventRegistration;
use App\Http\Requests\StoreEventRegistrationRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EventRegistrationController extends Controller
{
    public function create(Event $event): Response
    {
        Gate::authorize('register', $event);

        $event->load('department');

        return Inertia::render('Events/Register', [
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'department' => $event->department?->name,
                'starts_at' => $event->starts_at?->toISOString(),
            ],
        ]);
    }

    public function store(StoreEventRegistrationRequest $request, Event $event, CreateEventRegistration $action): RedirectResponse
    {
        $registration = $action->handle($event, $request->user(), $request->validated());

        return redirect()->route('events.index')
            ->with('status', 'Registration '.$registration->title.' submitted.');
    }
}
