<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\DepartmentAdmin;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DepartmentAdmin>
 */
class DepartmentAdminFactory extends Factory
{
    public function definition(): array
    {
        return [
            'department_id' => Department::factory(),
            'user_id' => User::factory(),
            'is_active' => true,
        ];
    }
}
