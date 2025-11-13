<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Role;

class RoleUserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'users_iduser' => User::inRandomOrder()->first()->id,
            'roles_idrole' => Role::inRandomOrder()->first()->id,
        ];
    }
}


