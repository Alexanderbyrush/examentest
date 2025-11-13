<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\Company;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(10),
            'price' => $this->faker->randomFloat(2, 20, 200),
            'image' => $this->faker->imageUrl(),

            'categories_idcategory' => Category::inRandomOrder()->first()->id,
            'companies_idcompany' => Company::inRandomOrder()->first()->id,
        ];
    }
}
