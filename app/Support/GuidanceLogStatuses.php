<?php

namespace App\Support;

final class GuidanceLogStatuses
{
    public const DRAFT = 'draft';
    public const SUBMITTED = 'submitted';
    public const REVISION_REQUESTED = 'revision_requested';
    public const APPROVED = 'approved';
    public const CANCELLED = 'cancelled';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::DRAFT,
            self::SUBMITTED,
            self::REVISION_REQUESTED,
            self::APPROVED,
            self::CANCELLED,
        ];
    }
}
