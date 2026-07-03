<?php

namespace App\Support;

final class EventRegistrationStatuses
{
    public const DRAFT = 'draft';
    public const SUBMITTED = 'submitted';
    public const REVISION_REQUESTED = 'revision_requested';
    public const SUPERVISOR_APPROVED = 'supervisor_approved';
    public const DEPARTMENT_HEAD_REVIEW = 'department_head_review';
    public const DEPARTMENT_HEAD_APPROVED = 'department_head_approved';
    public const SCHEDULED = 'scheduled';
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
            self::SUBMITTED,
            self::REVISION_REQUESTED,
            self::SUPERVISOR_APPROVED,
            self::DEPARTMENT_HEAD_REVIEW,
            self::DEPARTMENT_HEAD_APPROVED,
            self::SCHEDULED,
            self::PUBLISHED,
            self::COMPLETED,
            self::CANCELLED,
        ];
    }
}
