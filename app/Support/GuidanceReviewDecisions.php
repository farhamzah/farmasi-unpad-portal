<?php

namespace App\Support;

final class GuidanceReviewDecisions
{
    public const APPROVED = 'approved';
    public const REVISION_REQUESTED = 'revision_requested';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::APPROVED,
            self::REVISION_REQUESTED,
        ];
    }
}
