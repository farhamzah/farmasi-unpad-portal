<?php

namespace Database\Factories;

use App\Models\GuidanceLog;
use App\Models\GuidanceLogComment;
use App\Models\Lecturer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GuidanceLogComment>
 */
class GuidanceLogCommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'guidance_log_id' => GuidanceLog::factory(),
            'user_id' => User::factory(),
            'lecturer_id' => Lecturer::factory(),
            'comment' => fake()->sentence(),
            'is_internal' => false,
        ];
    }
}
