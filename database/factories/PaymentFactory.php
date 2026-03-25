<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Contract;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'agency_id' => Agency::factory(),
            'branch_id' => Branch::factory(),
            'contract_id' => Contract::factory(),
            'reservation_id' => null,
            'client_id' => Client::factory(),
            'amount' => fake()->randomFloat(2, 80, 1200),
            'payment_method' => fake()->randomElement(['cash', 'bank_transfer', 'card', 'cheque']),
            'payment_date' => fake()->dateTimeBetween('-3 months', 'now'),
            'reference' => fake()->bothify('PAY-#####'),
            'notes' => fake()->sentence(),
            'status' => fake()->randomElement(['paid', 'partial', 'pending']),
        ];
    }
}
