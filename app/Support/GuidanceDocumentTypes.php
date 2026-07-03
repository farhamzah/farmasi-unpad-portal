<?php

namespace App\Support;

final class GuidanceDocumentTypes
{
    public const DRAFT = 'draft';
    public const PRESENTATION = 'presentation';
    public const JOURNAL = 'journal';
    public const DATA = 'data';
    public const OTHER = 'other';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return [
            self::DRAFT,
            self::PRESENTATION,
            self::JOURNAL,
            self::DATA,
            self::OTHER,
        ];
    }
}
