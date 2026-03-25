<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\MaintenanceRecord;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceRecord>
 */
class MaintenanceRecordFactory extends Factory
{
    protected $model = MaintenanceRecord::class;

    public function definition(): array
    {
        return [
            'agency_id' => Agency::factory(),
            'branch_id' => Branch::factory(),
            'vehicle_id' => Vehicle::factory(),
            'type' => fake()->randomElement(['service', 'repair', 'inspection']),
            'title' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'provider' => fake()->company(),
            'start_date' => fake()->dateTimeBetween('-2 months', '+1 month'),
            'end_date' => fake()->dateTimeBetween('+2 days', '+2 months'),
            'mileage' => fake()->numberBetween(10000, 120000),
            'cost' => fake()->randomFloat(2, 50, 2200),
            'status' => fake()->randomElement(['scheduled', 'in_progress', 'completed']),
            'reminder_at' => fake()->dateTimeBetween('now', '+3 months'),
        ];
    }
}
