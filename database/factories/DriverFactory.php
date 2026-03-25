<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Driver>
 */
class DriverFactory extends Factory
{
    protected $model = Driver::class;

    public function definition(): array
    {
        return [
            'agency_id' => Agency::factory(),
            'branch_id' => Branch::factory(),
            'full_name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'id_number' => fake()->bothify('DRV#######'),
            'license_number' => fake()->bothify('LIC#######'),
            'license_expiry' => fake()->dateTimeBetween('+1 year', '+5 years'),
            'address' => fake()->address(),
            'status' => 'active',
            'notes' => fake()->sentence(),
        ];
    }
}
