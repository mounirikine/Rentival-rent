<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Contract;
use App\Models\Driver;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    protected $model = Contract::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-5 days', '+5 days');
        $end = (clone $start)->modify('+'.fake()->numberBetween(2, 10).' days');

        return [
            'agency_id' => Agency::factory(),
            'branch_id' => Branch::factory(),
            'reservation_id' => null,
            'client_id' => Client::factory(),
            'vehicle_id' => Vehicle::factory(),
            'driver_id' => null,
            'contract_number' => 'CNT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
            'start_datetime' => $start,
            'end_datetime' => $end,
            'terms' => fake()->paragraph(),
            'subtotal' => fake()->randomFloat(2, 100, 1200),
            'tax' => fake()->randomFloat(2, 20, 200),
            'extra_fees' => fake()->randomFloat(2, 0, 100),
            'deposit' => fake()->randomFloat(2, 150, 1000),
            'total' => fake()->randomFloat(2, 150, 1500),
            'outstanding_balance' => fake()->randomFloat(2, 0, 500),
            'status' => fake()->randomElement(['draft', 'active', 'completed']),
            'template_locale' => 'en',
            'metadata' => ['source' => 'factory'],
        ];
    }
}
