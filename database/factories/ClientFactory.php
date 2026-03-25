<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'agency_id' => Agency::factory(),
            'branch_id' => Branch::factory(),
            'type' => 'individual',
            'full_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'date_of_birth' => fake()->dateTimeBetween('-55 years', '-21 years'),
            'nationality' => fake()->country(),
            'address' => fake()->address(),
            'id_card_number' => fake()->bothify('ID-#######'),
            'passport_number' => fake()->bothify('P-#######'),
            'driving_license_number' => fake()->bothify('DL-#######'),
            'license_expiry_date' => fake()->dateTimeBetween('+1 year', '+5 years'),
            'notes' => fake()->sentence(),
            'is_blacklisted' => false,
            'trust_score' => fake()->numberBetween(70, 100),
        ];
    }
}
