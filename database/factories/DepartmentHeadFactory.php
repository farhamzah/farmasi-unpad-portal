<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\DepartmentHead;
use App\Models\Lecturer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DepartmentHead>
 */
class DepartmentHeadFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'lecturer_id' => Lecturer::factory(),
            'starts_at' => now()->startOfYear(),
            'ends_at' => null,
            'is_active' => true,
        ];
    }
}
