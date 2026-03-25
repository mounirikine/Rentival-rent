<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SubscriptionReviewRequest;
use App\Http\Resources\EntityResource;
use App\Models\Subscription;
use App\Services\SubscriptionWorkflowService;

class SubscriptionReviewController extends Controller
{
    public function index()
    {
        return EntityResource::collection(
            Subscription::query()
                ->with(['agency', 'plan', 'payments'])
                ->whereIn('status', ['pending_payment', 'proof_submitted', 'under_review', 'rejected'])
                ->latest()
                ->paginate(15)
        );
    }

    public function show(string $id)
    {
        return EntityResource::make(
            Subscription::query()->with(['agency', 'plan', 'payments.reviewer'])->findOrFail($id)
        );
    }

    public function review(string $id, SubscriptionReviewRequest $request, SubscriptionWorkflowService $workflowService)
    {
        $subscription = Subscription::query()->with('payments')->findOrFail($id);

        $result = match ($request->string('status')->toString()) {
            'active' => $workflowService->approve($subscription, $request->validated(), $request->user()),
            'rejected' => $workflowService->reject($subscription, $request->validated(), $request->user()),
            default => tap($subscription)->update($request->validated()),
        };

        return response()->json([
            'message' => 'Subscription review updated successfully.',
            'data' => EntityResource::make($result->fresh(['agency', 'plan', 'payments'])),
        ]);
    }
}
