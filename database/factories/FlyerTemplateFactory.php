<?php

namespace Database\Factories;

use App\Models\FlyerTemplate;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<FlyerTemplate>
 */
class FlyerTemplateFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Template Flyer Dummy '.fake()->unique()->word();

        return [
            'name' => $name,
            'code' => Str::slug($name),
            'description' => 'Template dummy untuk flyer acara.',
            'layout_config' => [
                'accent' => 'emerald',
                'format' => 'portrait',
            ],
            'is_active' => true,
            'created_by_user_id' => User::factory(),
        ];
    }
}
