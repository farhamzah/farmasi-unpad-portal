<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Models\Department;
use App\Models\Event;
use App\Support\EventModes;
use App\Support\EventScheduleTypes;
use App\Support\EventStatuses;
use App\Support\EventTypes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(Request $request): Response
    {
        $departmentIds = $request->user()->manageableDepartmentIds();

        $events = Event::query()
            ->with('department')
            ->whereIn('department_id', $departmentIds)
            ->latest()
            ->get()
            ->map(fn (Event $event) => [
                'id' => $event->id,
                'title' => $event->title,
                'department' => $event->department?->name,
                'status' => $event->status,
                'mode' => $event->mode,
                'starts_at' => $event->starts_at?->toISOString(),
                'can_manage_attendance' => in_array($event->status, [EventStatuses::APPROVED, EventStatuses::PUBLISHED], true),
            ]);

        return Inertia::render('Admin/Events/Index', [
            'events' => $events,
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', Event::class);

        $departments = Department::query()
            ->whereIn('id', $request->user()->manageableDepartmentIds())
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return Inertia::render('Admin/Events/Create', [
            'departments' => $departments,
            'eventTypes' => EventTypes::values(),
            'scheduleTypes' => EventScheduleTypes::values(),
            'modes' => EventModes::values(),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $title = $validated['title'];

        $event = Event::query()->create([
            ...Arr::except($validated, ['open_registration']),
            'created_by_user_id' => $request->user()->id,
            'slug' => $this->uniqueSlug($title),
            'status' => $request->boolean('open_registration')
                ? EventStatuses::OPEN
                : EventStatuses::DRAFT,
        ]);

        return redirect()->route('admin.events.index')
            ->with('status', 'Event '.$event->title.' created.');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $suffix = 2;

        while (Event::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
