<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'agency_id' => Agency::factory(),
            'branch_id' => Branch::factory(),
            'brand' => fake()->randomElement(['Toyota', 'Renault', 'Peugeot', 'BMW', 'Mercedes']),
            'model' => fake()->randomElement(['Corolla', 'Clio', '208', 'X3', 'C220']),
            'version' => fake()->randomElement(['Standard', 'Sport', 'Business']),
            'year' => fake()->numberBetween(2018, 2025),
            'plate_number' => fake()->unique()->bothify('###-?-##'),
            'vin' => fake()->unique()->bothify('VIN###############'),
            'color' => fake()->safeColorName(),
            'fuel_type' => fake()->randomElement(['diesel', 'petrol', 'hybrid']),
            'transmission' => fake()->randomElement(['manual', 'automatic']),
            'mileage' => fake()->numberBetween(10000, 120000),
            'seats' => fake()->numberBetween(4, 7),
            'category' => fake()->randomElement(['economy', 'suv', 'business']),
            'daily_price' => fake()->randomFloat(2, 30, 200),
            'weekly_price' => fake()->randomFloat(2, 180, 1200),
            'monthly_price' => fake()->randomFloat(2, 650, 3200),
            'default_deposit_amount' => fake()->randomFloat(2, 150, 1200),
            'status' => fake()->randomElement(['available', 'rented', 'maintenance']),
            'description' => fake()->sentence(),
        ];
    }
}
