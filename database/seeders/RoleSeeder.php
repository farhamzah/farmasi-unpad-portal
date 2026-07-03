<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Support\UserRoles;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (UserRoles::labels() as $code => $name) {
            Role::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'description' => 'Dummy role untuk '.$name.'.',
                ],
            );
        }
    }
}
