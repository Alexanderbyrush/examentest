<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Delivery;

class VehicleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'brand' => $this->faker->company(),
            'model' => $this->faker->word(),
            'year' => $this->faker->year(),
            'plate' => strtoupper($this->faker->bothify('???###')),
            'type' => $this->faker->word(),
            'deliveries_idelevery' => Delivery::inRandomOrder()->first()->id,
        ];
    }
}

