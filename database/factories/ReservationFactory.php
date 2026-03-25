<?php

namespace Database\Factories;

use App\Models\Agency;
use App\Models\Branch;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        $pickup = fake()->dateTimeBetween('-5 days', '+10 days');
        $return = (clone $pickup)->modify('+'.fake()->numberBetween(2, 8).' days');

        return [
            'agency_id' => Agency::factory(),
            'branch_id' => Branch::factory(),
            'client_id' => Client::factory(),
            'vehicle_id' => Vehicle::factory(),
            'driver_id' => null,
            'pickup_date' => $pickup,
            'pickup_time' => '10:00',
            'return_date' => $return,
            'return_time' => '10:00',
            'pickup_location' => fake()->city(),
            'return_location' => fake()->city(),
            'with_driver' => false,
            'rental_amount' => fake()->randomFloat(2, 100, 1200),
            'deposit_amount' => fake()->randomFloat(2, 150, 1000),
            'discount_amount' => fake()->randomFloat(2, 0, 150),
            'tax_amount' => fake()->randomFloat(2, 20, 200),
            'extra_amount' => fake()->randomFloat(2, 0, 100),
            'total_amount' => fake()->randomFloat(2, 150, 1500),
            'status' => fake()->randomElement(['pending', 'confirmed', 'ongoing', 'completed']),
            'optional_extras' => ['gps' => true],
            'notes' => fake()->sentence(),
        ];
    }
}
