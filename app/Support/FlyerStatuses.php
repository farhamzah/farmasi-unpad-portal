<?php

namespace App\Support;

final class FlyerStatuses
{
    public const DRAFT = 'draft';
    public const GENERATED = 'generated';
    public const PUBLISHED = 'published';
    public const ARCHIVED = 'archived';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::DRAFT,
            self::GENERATED,
            self::PUBLISHED,
            self::ARCHIVED,
        ];
    }
}
