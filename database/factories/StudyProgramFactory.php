<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use App\Support\DegreeLevels;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        $degreeLevel = fake()->randomElement(DegreeLevels::values());

        return [
            'code' => strtoupper(fake()->unique()->bothify($degreeLevel.'-??')),
            'name' => 'Program Studi '.$degreeLevel.' '.fake()->unique()->words(2, true),
            'degree_level' => $degreeLevel,
            'is_active' => true,
        ];
    }
}
