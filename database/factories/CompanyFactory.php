<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_name' => $this->faker->company(),
            'legal_representative_name' => $this->faker->firstName(),
            'legal_representative_lastname' => $this->faker->lastName(),
            'legal_representative_dni' => $this->faker->numerify('#########'),
            'nit' => $this->faker->numerify('########-#'),
            'person_type' => $this->faker->randomElement(['natural', 'juridica']),
            'legal_representative_email' => $this->faker->email(),
            'legal_name_company' => $this->faker->company(),
            'legal_and_conditions' => 1,
            'processing_of_personal_data' => 1,
            'pdf_single_tax_registry' => $this->faker->url(),
            'pdf_bank_certificate' => $this->faker->url(),
            'pdf_legal_representative' => $this->faker->url(),
            'profile_photo' => $this->faker->imageUrl(),
            'account_holder_name' => $this->faker->firstName(),
            'account_holder_lastname' => $this->faker->lastName(),
            'bank_name' => $this->faker->word(),
            'account_type' => $this->faker->randomElement(['ahorros', 'corriente']),
            'account_number' => $this->faker->numerify('##########'),
            'billing_address' => $this->faker->address(),
            'billing_contact_phone_number' => $this->faker->phoneNumber(),
            'billing_contact_email' => $this->faker->email(),

            // 🔥 ESTA ES LA CLAVE
            'users_iduser' => User::factory(),
        ];
    }
}
