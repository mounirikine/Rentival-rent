<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\VehicleRequest;
use App\Models\Plan;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends BaseCrudController
{
    protected string $model = Vehicle::class;

    protected array $search = ['brand', 'model', 'plate_number', 'vin', 'category'];

    protected array $filters = ['branch_id', 'status', 'category'];

    protected array $fileFields = ['thumbnail_path' => 'vehicles/thumbnails'];

    protected array $multipleFileFields = ['gallery_images' => 'vehicles/gallery'];

    public function index(Request $request)
    {
        return parent::index($request)->additional([
            'vehicle_meta' => $this->vehicleMeta($request),
        ]);
    }

    public function store(VehicleRequest $request)
    {
        $meta = $this->vehicleMeta($request);

        if ($meta['limit_reached']) {
            return response()->json([
                'message' => $meta['limit_message'],
                'errors' => [
                    'plan' => [$meta['limit_message']],
                ],
                'vehicle_meta' => $meta,
            ], 422);
        }

        $vehicle = $this->query()->create($this->payload($request));
        $vehicle->refresh();

        $updatedMeta = $this->vehicleMeta($request);

        return response()->json([
            'message' => $this->createdMessage($updatedMeta),
            'data' => $vehicle->toArray(),
            'vehicle_meta' => $updatedMeta,
        ], 201);
    }

    public function update(VehicleRequest $request, string $id)
    {
        $vehicle = $this->findModel($id);
        $vehicle->update($this->payload($request, $vehicle));
        $vehicle->refresh();

        return response()->json([
            'message' => 'Vehicle details updated successfully.',
            'data' => $vehicle->toArray(),
            'vehicle_meta' => $this->vehicleMeta($request),
        ]);
    }

    protected function vehicleMeta(Request $request): array
    {
        $agency = $request->user()->agency;
        $subscription = $agency?->currentSubscription?->loadMissing('plan');
        $plan = $subscription?->plan;
        $used = $agency?->vehicles()->count() ?? 0;
        $limit = $this->vehicleLimit($plan);
        $unlimited = $limit === null;
        $remaining = $unlimited ? null : max($limit - $used, 0);
        $limitReached = ! $unlimited && $used >= $limit;

        return [
            'used' => $used,
            'limit' => $limit,
            'remaining' => $remaining,
            'unlimited' => $unlimited,
            'limit_reached' => $limitReached,
            'plan_name' => $plan?->name,
            'plan_status' => $subscription?->status,
            'summary' => $this->summaryMessage($used, $limit, $remaining, $plan?->name),
            'limit_message' => $this->limitReachedMessage($limit, $plan?->name),
        ];
    }

    protected function vehicleLimit(?Plan $plan): ?int
    {
        if (! $plan || $plan->vehicle_limit === null) {
            return null;
        }

        return (int) $plan->vehicle_limit;
    }

    protected function summaryMessage(int $used, ?int $limit, ?int $remaining, ?string $planName): string
    {
        $label = $planName ? " on your {$planName} plan" : '';

        if ($limit === null) {
            return "You are using {$used} {$this->pluralize($used, 'vehicle')}{$label}. Your plan currently allows unlimited vehicles.";
        }

        return "You are using {$used} of {$limit} {$this->pluralize($limit, 'vehicle')}{$label}. {$remaining} {$this->pluralize($remaining ?? 0, 'vehicle')} available.";
    }

    protected function limitReachedMessage(?int $limit, ?string $planName): string
    {
        $planLabel = $planName ? " on your {$planName} plan" : '';
        $count = $limit ?? 0;

        return "You have reached the {$count}-vehicle limit{$planLabel}. Upgrade your plan to add another vehicle.";
    }

    protected function createdMessage(array $meta): string
    {
        if ($meta['unlimited']) {
            return "Vehicle created successfully. You now have {$meta['used']} {$this->pluralize($meta['used'], 'vehicle')} in your fleet.";
        }

        return "Vehicle created successfully. {$meta['remaining']} {$this->pluralize($meta['remaining'], 'vehicle')} still available in your plan.";
    }

    protected function pluralize(int $count, string $noun): string
    {
        return $count === 1 ? $noun : "{$noun}s";
    }
}
