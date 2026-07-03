<?php

namespace App\Actions;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Flyer;
use App\Models\FlyerTemplate;
use App\Models\User;
use App\Support\FlyerStatuses;

class GenerateEventFlyer
{
    public function handle(Event $event, User $generator, ?FlyerTemplate $template = null): Flyer
    {
        $event->loadMissing([
            'department',
            'registrations.student',
            'registrations.primarySupervisor',
        ]);

        $template ??= FlyerTemplate::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->first();

        return Flyer::query()->create([
            'event_id' => $event->id,
            'flyer_template_id' => $template?->id,
            'generated_by_user_id' => $generator->id,
            'title' => 'Flyer - '.$event->title,
            'content_snapshot' => $this->snapshot($event, $template),
            'status' => FlyerStatuses::GENERATED,
            'file_path' => null,
            'generated_at' => now(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function snapshot(Event $event, ?FlyerTemplate $template): array
    {
        return [
            'brand' => [
                'faculty' => 'Fakultas Farmasi',
                'institution' => 'Universitas Padjadjaran',
                'template_name' => $template?->name,
                'template_code' => $template?->code,
            ],
            'event' => [
                'id' => $event->id,
                'title' => $event->title,
                'description' => $event->description,
                'department' => $event->department?->name,
                'department_code' => $event->department?->code,
                'event_type' => $event->event_type,
                'schedule_type' => $event->schedule_type,
                'mode' => $event->mode,
                'location' => $event->location,
                'starts_at' => $event->starts_at?->toISOString(),
                'ends_at' => $event->ends_at?->toISOString(),
                'status' => $event->status,
                'event_detail_url' => route('events.show', $event),
                'event_detail_placeholder' => 'Open event detail after login.',
            ],
            'registration' => [
                'opens_at' => $event->registration_opens_at?->toISOString(),
                'closes_at' => $event->registration_closes_at?->toISOString(),
                'presenter_quota' => $event->presenter_quota,
                'participant_quota' => $event->participant_quota,
                'submitted_count' => $event->registrations->count(),
                'presenters' => $event->registrations
                    ->sortBy('created_at')
                    ->values()
                    ->map(fn (EventRegistration $registration) => [
                        'student_name' => $registration->student?->name,
                        'presentation_title' => $registration->title,
                        'presentation_type' => $registration->presentation_type,
                        'primary_supervisor' => $registration->primarySupervisor?->name,
                        'status' => $registration->status,
                    ])
                    ->all(),
            ],
            'export' => [
                'format' => 'html_preview',
                'file_path' => null,
                'note' => 'PDF and image export are deferred until a rendering dependency is selected.',
            ],
        ];
    }
}
