<?php

namespace App\Support;

final class ApprovalDecisions
{
    public const APPROVED = 'approved';
    public const REVISION_REQUESTED = 'revision_requested';
    public const REJECTED = 'rejected';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::APPROVED,
            self::REVISION_REQUESTED,
            self::REJECTED,
        ];
    }
}
