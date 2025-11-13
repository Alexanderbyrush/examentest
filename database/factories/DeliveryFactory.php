<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class DeliveryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'gender' => $this->faker->randomElement(['male', 'female', 'other']),
            'birth_date' => $this->faker->date(),
            'vehicle_type' => $this->faker->word(),
            'dni_document_front' => $this->faker->imageUrl(),
            'dni_document_back' => $this->faker->imageUrl(),
            'driving_license' => $this->faker->imageUrl(),
            'transit_license' => $this->faker->imageUrl(),
            'mandatory_insurance' => $this->faker->imageUrl(),
            'profile_photo' => $this->faker->imageUrl(),
            'users_iduser' => User::inRandomOrder()->first()->id,
        ];
    }
}


