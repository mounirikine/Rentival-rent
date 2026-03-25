<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        $name = fake()->randomElement(['Basic', 'Pro', 'Premium']).' '.fake()->unique()->numberBetween(10, 99);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'monthly_price' => fake()->randomFloat(2, 49, 299),
            'yearly_price' => fake()->randomFloat(2, 499, 2499),
            'vehicle_limit' => fake()->numberBetween(5, 100),
            'user_limit' => fake()->numberBetween(2, 50),
            'branch_limit' => fake()->numberBetween(1, 10),
            'storage_limit' => fake()->numberBetween(5, 500),
            'feature_flags' => ['reports' => true, 'exports' => true],
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
