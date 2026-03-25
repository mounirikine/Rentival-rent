<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subscription\PlanSelectionRequest;
use App\Http\Requests\Subscription\SubscriptionProofRequest;
use App\Http\Resources\EntityResource;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionWorkflowService;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function current(Request $request)
    {
        $agency = $request->user()->agency->load([
            'currentSubscription.plan',
            'subscriptions.plan',
        ]);

        $currentSubscription = $agency->currentSubscription?->load([
            'plan',
            'payments' => fn ($query) => $query->latest(),
            'payments.reviewer',
        ]);

        return response()->json([
            'data' => [
                'agency' => $agency,
                'current_subscription' => $currentSubscription,
                'history' => EntityResource::collection(
                    $agency->subscriptions()
                        ->with([
                            'plan',
                            'payments' => fn ($query) => $query->latest(),
                        ])
                        ->latest()
                        ->get()
                ),
                'plans' => EntityResource::collection(Plan::query()->where('is_active', true)->get()),
                'bank_details' => config('rentiva.bank_transfer'),
            ],
        ]);
    }

    public function selectPlan(PlanSelectionRequest $request, SubscriptionWorkflowService $workflowService)
    {
        $subscription = $workflowService->createPendingSubscription(
            $request->user()->agency,
            Plan::query()->findOrFail($request->integer('plan_id')),
            $request->string('billing_cycle')->toString()
        );

        return response()->json([
            'message' => 'Subscription plan selected. Upload your transfer proof to continue.',
            'data' => EntityResource::make($subscription->load('plan')),
            'bank_details' => config('rentiva.bank_transfer'),
        ], 201);
    }

    public function submitProof(string $id, SubscriptionProofRequest $request, SubscriptionWorkflowService $workflowService)
    {
        $subscription = Subscription::query()
            ->where('agency_id', $request->user()->agency_id)
            ->findOrFail($id);

        $workflowService->assertCanSubmitProof($subscription);

        $proofPath = $workflowService->replaceProofFile(null, 'subscriptions/proofs', $request->file('proof_path'));

        $payment = $workflowService->submitProof($subscription, [
            'transfer_date' => $request->validated('transfer_date'),
            'notes' => $request->validated('notes'),
            'proof_path' => $proofPath,
            'proof_original_name' => $request->file('proof_path')->getClientOriginalName(),
        ]);

        return response()->json([
            'message' => 'Your receipt has been uploaded successfully. Your order is now waiting for admin confirmation.',
            'data' => EntityResource::make($payment->load('subscription.plan')),
        ], 201);
    }
}
