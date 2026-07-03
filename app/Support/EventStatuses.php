<?php

namespace App\Support;

final class EventStatuses
{
    public const DRAFT = 'draft';
    public const OPEN = 'open';
    public const REVIEW = 'review';
    public const APPROVED = 'approved';
    public const PUBLISHED = 'published';
    public const COMPLETED = 'completed';
    public const CANCELLED = 'cancelled';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::DRAFT,
            self::OPEN,
            self::REVIEW,
            self::APPROVED,
            self::PUBLISHED,
            self::COMPLETED,
            self::CANCELLED,
        ];
    }
}
