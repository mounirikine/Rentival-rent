<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition(): array
    {
        return [
            'agency_id' => Agency::factory(),
            'branch_id' => Branch::factory(),
            'vehicle_id' => Vehicle::factory(),
            'category' => fake()->randomElement(['fuel', 'maintenance', 'insurance', 'rent', 'admin']),
            'title' => fake()->sentence(3),
            'amount' => fake()->randomFloat(2, 25, 1500),
            'expense_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'payment_method' => fake()->randomElement(['cash', 'bank_transfer', 'card']),
            'supplier' => fake()->company(),
            'notes' => fake()->sentence(),
        ];
    }
}
