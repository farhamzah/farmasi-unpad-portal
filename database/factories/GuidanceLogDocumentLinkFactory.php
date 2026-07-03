<?php

namespace Database\Factories;

use App\Models\GuidanceLog;
use App\Models\GuidanceLogDocumentLink;
use App\Support\GuidanceDocumentTypes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GuidanceLogDocumentLink>
 */
class GuidanceLogDocumentLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'guidance_log_id' => GuidanceLog::factory(),
            'title' => 'Dokumen Dummy '.fake()->words(2, true),
            'document_type' => fake()->randomElement(GuidanceDocumentTypes::values()),
            'drive_url' => 'https://drive.google.com/dummy/'.fake()->uuid(),
            'notes' => fake()->optional()->sentence(),
            'version_label' => fake()->optional()->bothify('v#'),
        ];
    }
}
