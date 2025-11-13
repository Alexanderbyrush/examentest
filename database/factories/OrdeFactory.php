<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Product;
use App\Models\Service;
use App\Models\Company;

class OrdeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date' => $this->faker->date(),
            'name_customer' => $this->faker->name(),
            'address' => $this->faker->address(),
            'phone' => $this->faker->phoneNumber(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'quantity' => $this->faker->numberBetween(1, 50),

            'products_idproduct' => Product::inRandomOrder()->first()->id,
            'services_idservice' => Service::inRandomOrder()->first()->id,
            'companies_idcompany' => Company::inRandomOrder()->first()->id,
            'users_iduser' => User::inRandomOrder()->first()->id,
        ];
    }
}



