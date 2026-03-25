<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\UserRequest;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserController extends BaseCrudController
{
    protected string $model = User::class;

    protected array $with = ['branch'];

    protected array $search = ['name', 'email', 'phone', 'job_title'];

    protected array $filters = ['branch_id', 'status'];

    public function index(Request $request)
    {
        return parent::index($request)->additional([
            'user_meta' => $this->userMeta($request),
        ]);
    }

    protected function query(): Builder
    {
        return User::query()
            ->where('agency_id', auth()->user()->agency_id)
            ->where('is_super_admin', false);
    }

    public function store(UserRequest $request)
    {
        $meta = $this->userMeta($request);

        if ($meta['limit_reached']) {
            return response()->json([
                'message' => $meta['limit_message'],
                'errors' => [
                    'plan' => [$meta['limit_message']],
                ],
                'user_meta' => $meta,
            ], 422);
        }

        $user = $this->query()->create($this->payload($request));
        $this->afterSave($user, $request);
        $user->refresh();

        $updatedMeta = $this->userMeta($request);

        return response()->json([
            'message' => $this->createdMessage($updatedMeta),
            'data' => $user->load($this->with)->toArray(),
            'user_meta' => $updatedMeta,
        ], 201);
    }

    public function update(UserRequest $request, string $id)
    {
        $user = $this->findModel($id);
        $user->update($this->payload($request, $user));
        $this->afterSave($user, $request);
        $user->refresh();

        return response()->json([
            'message' => 'User details updated successfully.',
            'data' => $user->load($this->with)->toArray(),
            'user_meta' => $this->userMeta($request),
        ]);
    }

    protected function payload(FormRequest $request, ?Model $record = null): array
    {
        $data = parent::payload($request, $record);
        $data['agency_id'] = $request->user()->agency_id;
        $data['is_super_admin'] = false;

        if (empty($data['password'])) {
            unset($data['password']);
        } elseif (! Hash::isHashed($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        unset($data['role']);

        return $data;
    }

    protected function afterSave(Model $record, FormRequest $request): void
    {
        $record->syncRoles([$request->string('role')->toString()]);
    }

    protected function userMeta(Request $request): array
    {
        $agency = $request->user()->agency;
        $subscription = $agency?->currentSubscription?->loadMissing('plan');
        $plan = $subscription?->plan;
        $used = $this->query()->count();
        $limit = $this->userLimit($plan);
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

    protected function userLimit(?Plan $plan): ?int
    {
        if (! $plan || $plan->user_limit === null) {
            return null;
        }

        return (int) $plan->user_limit;
    }

    protected function summaryMessage(int $used, ?int $limit, ?int $remaining, ?string $planName): string
    {
        $label = $planName ? " on your {$planName} plan" : '';

        if ($limit === null) {
            return "You are using {$used} {$this->pluralize($used, 'user')}{$label}. Your plan currently allows unlimited users.";
        }

        return "You are using {$used} of {$limit} {$this->pluralize($limit, 'user')}{$label}. {$remaining} {$this->pluralize($remaining ?? 0, 'user')} available.";
    }

    protected function limitReachedMessage(?int $limit, ?string $planName): string
    {
        $planLabel = $planName ? " on your {$planName} plan" : '';
        $count = $limit ?? 0;

        return "You have reached the {$count}-user limit{$planLabel}. Upgrade your plan to add another team member.";
    }

    protected function createdMessage(array $meta): string
    {
        if ($meta['unlimited']) {
            return "User created successfully. You now have {$meta['used']} {$this->pluralize($meta['used'], 'user')} in your workspace.";
        }

        return "User created successfully. {$meta['remaining']} {$this->pluralize($meta['remaining'], 'user')} still available in your plan.";
    }

    protected function pluralize(int $count, string $noun): string
    {
        return $count === 1 ? $noun : "{$noun}s";
    }
}
