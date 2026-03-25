<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use App\Notifications\ActionNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SubscriptionWorkflowService
{
    public function assertCanSubmitProof(Subscription $subscription): void
    {
        $latestPayment = $subscription->payments()->latest()->first();

        if ($subscription->status === 'active') {
            throw ValidationException::withMessages([
                'proof_path' => ['Your account is already active. No additional receipt is required.'],
            ]);
        }

        if ($subscription->status === 'under_review' || $latestPayment?->status === 'under_review') {
            throw ValidationException::withMessages([
                'proof_path' => ['Your order has already been sent. Please wait for admin confirmation before uploading again.'],
            ]);
        }

        if (! in_array($subscription->status, ['pending_payment', 'rejected'], true)) {
            throw ValidationException::withMessages([
                'proof_path' => ['This subscription is not ready for a new receipt upload yet.'],
            ]);
        }
    }

    public function createPendingSubscription(Agency $agency, Plan $plan, string $billingCycle): Subscription
    {
        $price = $billingCycle === 'yearly' ? $plan->yearly_price : $plan->monthly_price;

        return DB::transaction(function () use ($agency, $plan, $billingCycle, $price) {
            $latestSubscription = $agency->subscriptions()->latest()->first();

            if ($latestSubscription && in_array($latestSubscription->status, ['under_review', 'active'], true)) {
                throw ValidationException::withMessages([
                    'plan_id' => [
                        $latestSubscription->status === 'active'
                            ? 'Your subscription is already active.'
                            : 'Your current subscription order is already under review. Please wait for admin confirmation.',
                    ],
                ]);
            }

            $payload = [
                'plan_id' => $plan->id,
                'billing_cycle' => $billingCycle,
                'status' => 'pending_payment',
                'price' => $price,
                'start_date' => null,
                'end_date' => null,
                'renewal_due_date' => null,
                'activated_at' => null,
                'suspended_at' => null,
                'rejected_at' => null,
                'rejection_reason' => null,
                'admin_note' => null,
            ];

            if ($latestSubscription && in_array($latestSubscription->status, ['pending_payment', 'rejected'], true)) {
                $latestSubscription->update($payload);
                $subscription = $latestSubscription;
            } else {
                $subscription = Subscription::query()->create([
                    'agency_id' => $agency->id,
                    ...$payload,
                ]);
            }

            $agency->update([
                'status' => 'pending',
                'activated_at' => null,
                'suspended_at' => null,
                'rejected_at' => null,
                'rejection_reason' => null,
            ]);

            return $subscription->fresh('plan');
        });
    }

    public function submitProof(Subscription $subscription, array $data): SubscriptionPayment
    {
        return DB::transaction(function () use ($subscription, $data) {
            $this->assertCanSubmitProof($subscription);

            $payment = SubscriptionPayment::query()->create([
                'subscription_id' => $subscription->id,
                'agency_id' => $subscription->agency_id,
                'amount' => $subscription->price,
                'transfer_date' => $data['transfer_date'] ?? null,
                'proof_path' => $data['proof_path'],
                'proof_original_name' => $data['proof_original_name'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => 'under_review',
            ]);

            $subscription->update([
                'status' => 'under_review',
                'rejected_at' => null,
                'rejection_reason' => null,
                'admin_note' => null,
            ]);

            $subscription->agency()->update([
                'status' => 'pending',
                'activated_at' => null,
                'suspended_at' => null,
                'rejected_at' => null,
                'rejection_reason' => null,
            ]);

            User::query()
                ->where('is_super_admin', true)
                ->get()
                ->each
                ->notify(new ActionNotification(
                    'New subscription proof submitted',
                    "{$subscription->agency->name} uploaded a bank transfer proof for manual review.",
                    'subscription',
                    '/admin/subscriptions'
                ));

            return $payment;
        });
    }

    public function approve(Subscription $subscription, array $data, User $admin): Subscription
    {
        return DB::transaction(function () use ($subscription, $data, $admin) {
            $startDate = $data['start_date'] ?? now()->toDateString();
            $endDate = $data['end_date']
                ?? ($subscription->billing_cycle === 'yearly'
                    ? now()->addYear()->subDay()->toDateString()
                    : now()->addMonth()->subDay()->toDateString());

            $subscription->update([
                'status' => 'active',
                'start_date' => $startDate,
                'end_date' => $endDate,
                'renewal_due_date' => $endDate,
                'activated_at' => now(),
                'suspended_at' => null,
                'rejected_at' => null,
                'admin_note' => $data['admin_note'] ?? null,
                'rejection_reason' => null,
            ]);

            $subscription->agency()->update([
                'status' => 'active',
                'activated_at' => now(),
                'rejected_at' => null,
                'rejection_reason' => null,
            ]);

            $subscription->payments()->latest()->first()?->update([
                'status' => 'approved',
                'reviewed_at' => now(),
                'reviewed_by' => $admin->id,
                'admin_note' => $data['admin_note'] ?? null,
            ]);

            $subscription->agency->users->each
                ->notify(new ActionNotification(
                    'Subscription approved',
                    'Your Rentiva subscription has been approved and your agency workspace is now active.',
                    'subscription',
                    '/agency'
                ));

            return $subscription->fresh(['agency', 'plan', 'payments']);
        });
    }

    public function reject(Subscription $subscription, array $data, User $admin): Subscription
    {
        return DB::transaction(function () use ($subscription, $data, $admin) {
            $subscription->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'activated_at' => null,
                'admin_note' => $data['admin_note'] ?? null,
                'rejection_reason' => $data['rejection_reason'] ?? 'Payment proof was rejected.',
            ]);

            $subscription->agency()->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejection_reason' => $data['rejection_reason'] ?? 'Payment proof was rejected.',
            ]);

            $subscription->payments()->latest()->first()?->update([
                'status' => 'rejected',
                'reviewed_at' => now(),
                'reviewed_by' => $admin->id,
                'admin_note' => $data['admin_note'] ?? null,
            ]);

            $subscription->agency->users->each
                ->notify(new ActionNotification(
                    'Subscription rejected',
                    $data['rejection_reason'] ?? 'Your payment proof was rejected. Please review the admin note and resubmit.',
                    'subscription',
                    '/subscription'
                ));

            return $subscription->fresh(['agency', 'plan', 'payments']);
        });
    }

    public function replaceProofFile(?string $existingPath, string $folder, $file): string
    {
        if ($existingPath) {
            Storage::disk('public')->delete($existingPath);
        }

        return $file->store($folder, 'public');
    }
}
