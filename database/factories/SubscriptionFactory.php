<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        $billingCycle = fake()->randomElement(['monthly', 'yearly']);

        return [
            'agency_id' => Agency::factory(),
            'plan_id' => Plan::factory(),
            'billing_cycle' => $billingCycle,
            'status' => 'active',
            'price' => $billingCycle === 'yearly' ? 1499 : 149,
            'start_date' => now()->subDays(10),
            'end_date' => $billingCycle === 'yearly' ? now()->addYear() : now()->addMonth(),
            'renewal_due_date' => $billingCycle === 'yearly' ? now()->addYear() : now()->addMonth(),
            'activated_at' => now()->subDays(10),
        ];
    }
}
