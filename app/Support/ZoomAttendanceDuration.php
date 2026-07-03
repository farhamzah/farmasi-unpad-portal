<?php

namespace App\Support;

use App\Models\Event;

final class ZoomAttendanceDuration
{
    public const FALLBACK_THRESHOLD_MINUTES = 60;

    public static function thresholdMinutes(Event $event): int
    {
        if ($event->starts_at && $event->ends_at && $event->ends_at->gt($event->starts_at)) {
            return max(1, (int) ceil($event->starts_at->diffInMinutes($event->ends_at) * 0.7));
        }

        return self::FALLBACK_THRESHOLD_MINUTES;
    }

    public static function statusFor(Event $event, int $durationMinutes): string
    {
        return $durationMinutes >= self::thresholdMinutes($event)
            ? AttendanceRecordStatuses::VALID
            : AttendanceRecordStatuses::NEEDS_REVIEW;
    }
}
