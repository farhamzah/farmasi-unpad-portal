<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Flyer;
use App\Models\FlyerTemplate;
use App\Models\User;
use App\Support\FlyerStatuses;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Flyer>
 */
class FlyerFactory extends Factory
{
    public function definition(): array
    {
        $title = 'Flyer Dummy '.fake()->unique()->words(3, true);

        return [
            'event_id' => Event::factory(),
            'flyer_template_id' => FlyerTemplate::factory(),
            'generated_by_user_id' => User::factory(),
            'title' => $title,
            'content_snapshot' => [
                'event' => [
                    'title' => $title,
                    'department' => 'Departemen Dummy',
                ],
            ],
            'status' => FlyerStatuses::GENERATED,
            'file_path' => null,
            'generated_at' => now(),
        ];
    }
}
