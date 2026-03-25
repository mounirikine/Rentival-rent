<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\BaseRequest;
use App\Models\Vehicle;

class ReservationRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'branch_id' => ['nullable', 'exists:branches,id'],
            'client_id' => ['required', 'exists:clients,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'pickup_date' => ['required', 'date'],
            'pickup_time' => ['required', 'date_format:H:i'],
            'return_date' => ['required', 'date', 'after_or_equal:pickup_date'],
            'return_time' => ['required', 'date_format:H:i'],
            'pickup_location' => ['nullable', 'string', 'max:255'],
            'return_location' => ['nullable', 'string', 'max:255'],
            'with_driver' => ['nullable', 'boolean'],
            'rental_amount' => ['nullable', 'numeric', 'min:0'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'extra_amount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'string', 'max:50'],
            'optional_extras' => ['nullable'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $vehicleId = $this->input('vehicle_id');
                $pickupDate = $this->input('pickup_date');
                $returnDate = $this->input('return_date');

                if (! $vehicleId || ! $pickupDate || ! $returnDate) {
                    return;
                }

                $reservationId = $this->route('reservation');
                $reservationId = is_object($reservationId) ? $reservationId->id : $reservationId;

                $isAvailable = Vehicle::query()
                    ->whereKey($vehicleId)
                    ->whereNotIn('status', ['maintenance', 'breakdown', 'out_of_service', 'sold', 'archived'])
                    ->whereDoesntHave('reservations', function ($query) use ($pickupDate, $returnDate, $reservationId) {
                        $query->when($reservationId, fn ($subQuery) => $subQuery->where('id', '!=', $reservationId));
                        $query->whereIn('status', ['pending', 'confirmed', 'ongoing'])
                            ->whereDate('pickup_date', '<=', $returnDate)
                            ->whereDate('return_date', '>=', $pickupDate);
                    })
                    ->exists();

                if (! $isAvailable) {
                    $validator->errors()->add('vehicle_id', 'The selected vehicle is not available for the chosen reservation dates.');
                }
            },
        ];
    }
}
