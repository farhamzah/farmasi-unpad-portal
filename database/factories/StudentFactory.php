<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\DegreeLevels;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        $degreeLevel = fake()->randomElement(DegreeLevels::values());

        return [
            'user_id' => null,
            'study_program_id' => StudyProgram::factory()->state([
                'degree_level' => $degreeLevel,
            ]),
            'department_id' => Department::factory(),
            'student_number' => fake()->unique()->numerify('250#######'),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'degree_level' => $degreeLevel,
            'cohort_year' => fake()->numberBetween(2021, 2026),
            'is_active' => true,
        ];
    }

    public function withUser(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => User::factory(),
        ]);
    }
}
