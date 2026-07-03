<?php

namespace App\Actions;

use App\Models\AttendanceSession;
use App\Models\Event;
use App\Models\User;
use App\Support\AttendanceSessionStatuses;

class CreateAttendanceSession
{
    public function __construct(private readonly RotateAttendanceToken $rotateToken)
    {
    }

    /**
     * @param array<string, mixed> $data
     */
    public function handle(Event $event, User $creator, array $data): AttendanceSession
    {
        $session = AttendanceSession::query()->create([
            'event_id' => $event->id,
            'created_by_user_id' => $creator->id,
            'title' => $data['title'] ?? 'Attendance '.$event->title,
            'opens_at' => $data['opens_at'] ?? null,
            'closes_at' => $data['closes_at'] ?? null,
            'require_location' => (bool) ($data['require_location'] ?? false),
            'require_ip' => (bool) ($data['require_ip'] ?? false),
            'allowed_ip_ranges' => $data['allowed_ip_ranges'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'radius_meters' => $data['radius_meters'] ?? null,
            'status' => AttendanceSessionStatuses::DRAFT,
        ]);

        return $this->rotateToken->handle($session);
    }
}
