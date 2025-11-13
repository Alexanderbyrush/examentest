<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Product;
use App\Models\Service;

class CartFactory extends Factory
{
    public function definition(): array
    {
        return [
            'quantity' => $this->faker->numberBetween(1, 20),
            'users_iduser' => User::inRandomOrder()->first()->id,
            'products_idproduct' => Product::inRandomOrder()->first()->id,
            'services_idservice' => Service::inRandomOrder()->first()->id,
        ];
    }
}

