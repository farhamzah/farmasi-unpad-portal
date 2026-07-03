<?php

namespace App\Actions;

use App\Models\AttendanceSession;
use App\Models\Event;
use App\Models\User;
use App\Support\AttendanceSessionStatuses;

class ResolveZoomAttendanceSession
{
    public function handle(Event $event, User $user): AttendanceSession
    {
        $session = $event->attendanceSessions()->latest()->first();

        if ($session) {
            return $session;
        }

        return AttendanceSession::query()->create([
            'event_id' => $event->id,
            'created_by_user_id' => $user->id,
            'title' => 'Zoom attendance '.$event->title,
            'opens_at' => $event->starts_at,
            'closes_at' => $event->ends_at,
            'status' => AttendanceSessionStatuses::CLOSED,
        ]);
    }
}
