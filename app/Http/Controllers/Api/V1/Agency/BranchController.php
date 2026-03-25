<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\BranchRequest;
use App\Models\Branch;
use App\Models\Plan;
use Illuminate\Http\Request;

class BranchController extends BaseCrudController
{
    protected string $model = Branch::class;

    protected array $search = ['name', 'city', 'manager_name'];

    protected array $filters = ['is_active'];

    public function index(Request $request)
    {
        return parent::index($request)->additional([
            'branch_meta' => $this->branchMeta($request),
        ]);
    }

    public function store(BranchRequest $request)
    {
        $meta = $this->branchMeta($request);

        if ($meta['limit_reached']) {
            return response()->json([
                'message' => $meta['limit_message'],
                'errors' => [
                    'plan' => [$meta['limit_message']],
                ],
                'branch_meta' => $meta,
            ], 422);
        }

        $branch = $this->query()->create($this->payload($request));
        $branch->refresh();

        $updatedMeta = $this->branchMeta($request);

        return response()->json([
            'message' => $this->createdMessage($updatedMeta),
            'data' => $branch->toArray(),
            'branch_meta' => $updatedMeta,
        ], 201);
    }

    public function update(BranchRequest $request, string $id)
    {
        $branch = $this->findModel($id);
        $branch->update($this->payload($request, $branch));
        $branch->refresh();

        return response()->json([
            'message' => 'Branch details updated successfully.',
            'data' => $branch->toArray(),
            'branch_meta' => $this->branchMeta($request),
        ]);
    }

    protected function branchMeta(Request $request): array
    {
        $agency = $request->user()->agency;
        $subscription = $agency?->currentSubscription?->loadMissing('plan');
        $plan = $subscription?->plan;
        $used = $agency?->branches()->count() ?? 0;
        $limit = $this->branchLimit($plan);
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

    protected function branchLimit(?Plan $plan): ?int
    {
        if (! $plan || $plan->branch_limit === null) {
            return null;
        }

        return (int) $plan->branch_limit;
    }

    protected function summaryMessage(int $used, ?int $limit, ?int $remaining, ?string $planName): string
    {
        $label = $planName ? " on your {$planName} plan" : '';

        if ($limit === null) {
            return "You are using {$used} {$this->pluralize($used)}{$label}. Your plan currently allows unlimited branches.";
        }

        return "You are using {$used} of {$limit} {$this->pluralize($limit)}{$label}. {$remaining} {$this->pluralize($remaining ?? 0)} available.";
    }

    protected function limitReachedMessage(?int $limit, ?string $planName): string
    {
        $planLabel = $planName ? " on your {$planName} plan" : '';
        $count = $limit ?? 0;

        return "You have reached the {$count}-branch limit{$planLabel}. Upgrade your plan to add another branch.";
    }

    protected function createdMessage(array $meta): string
    {
        if ($meta['unlimited']) {
            return "Branch created successfully. You now have {$meta['used']} {$this->pluralize($meta['used'])} in your workspace.";
        }

        return "Branch created successfully. {$meta['remaining']} {$this->pluralize($meta['remaining'])} still available in your plan.";
    }

    protected function pluralize(int $count): string
    {
        return $count === 1 ? 'branch' : 'branches';
    }
}
