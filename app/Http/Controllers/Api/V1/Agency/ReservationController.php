<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\ReservationRequest;
use App\Http\Resources\EntityResource;
use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class ReservationController extends BaseCrudController
{
    protected string $model = Reservation::class;

    protected array $with = ['client', 'vehicle', 'driver', 'branch'];

    protected array $search = ['pickup_location', 'return_location', 'status'];

    protected array $filters = ['status', 'branch_id', 'vehicle_id', 'client_id'];

    public function store(ReservationRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(ReservationRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }

    public function availability(Request $request)
    {
        $request->validate([
            'pickup_date' => ['required', 'date'],
            'return_date' => ['required', 'date', 'after_or_equal:pickup_date'],
            'ignore_reservation_id' => ['nullable', 'integer'],
        ]);

        $vehicles = Vehicle::query()
            ->with('branch')
            ->when($request->filled('branch_id'), fn ($query) => $query->where('branch_id', $request->input('branch_id')))
            ->whereNotIn('status', ['maintenance', 'breakdown', 'out_of_service', 'sold', 'archived'])
            ->whereDoesntHave('reservations', function ($query) use ($request) {
                $query->when($request->filled('ignore_reservation_id'), fn ($subQuery) => $subQuery->where('id', '!=', $request->integer('ignore_reservation_id')));
                $query->whereIn('status', ['pending', 'confirmed', 'ongoing'])
                    ->whereDate('pickup_date', '<=', $request->input('return_date'))
                    ->whereDate('return_date', '>=', $request->input('pickup_date'));
            })
            ->get();

        $vehicles->each(function (Vehicle $vehicle) use ($request) {
            $vehicle->setAttribute('availability_status', 'Available');
            $vehicle->setAttribute('availability_note', sprintf(
                'Ready from %s to %s',
                $request->date('pickup_date')->format('M j, Y'),
                $request->date('return_date')->format('M j, Y')
            ));
        });

        return response()->json([
            'data' => EntityResource::collection($vehicles),
        ]);
    }
}
