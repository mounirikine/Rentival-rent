<?php

namespace Tests\Feature;

use App\Models\Agency;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SubscriptionProofFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_receipt_and_amount_comes_from_selected_plan(): void
    {
        Storage::fake('public');

        $plan = Plan::factory()->create([
            'monthly_price' => 179,
            'yearly_price' => 1790,
        ]);

        $agency = Agency::factory()->create([
            'status' => 'pending',
            'activated_at' => null,
        ]);

        $user = User::factory()->for($agency)->create();

        $subscription = Subscription::factory()
            ->for($agency)
            ->for($plan)
            ->create([
                'billing_cycle' => 'monthly',
                'status' => 'pending_payment',
                'price' => 179,
                'start_date' => null,
                'end_date' => null,
                'renewal_due_date' => null,
                'activated_at' => null,
            ]);

        $response = $this->actingAs($user)->post("/api/v1/agency/subscription/{$subscription->id}/proof", [
            'proof_path' => UploadedFile::fake()->create('receipt.pdf', 120, 'application/pdf'),
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('message', 'Your receipt has been uploaded successfully. Your order is now waiting for admin confirmation.');

        $subscription->refresh();
        $payment = SubscriptionPayment::query()->firstOrFail();

        $this->assertSame('under_review', $subscription->status);
        $this->assertSame('179.00', $payment->amount);
        Storage::disk('public')->assertExists($payment->proof_path);
    }

    public function test_user_cannot_upload_again_while_receipt_is_under_review(): void
    {
        Storage::fake('public');

        $agency = Agency::factory()->create(['status' => 'pending']);
        $user = User::factory()->for($agency)->create();
        $subscription = Subscription::factory()->for($agency)->create([
            'status' => 'under_review',
            'price' => 299,
        ]);

        SubscriptionPayment::query()->create([
            'subscription_id' => $subscription->id,
            'agency_id' => $agency->id,
            'amount' => 299,
            'proof_path' => 'subscriptions/proofs/original-receipt.pdf',
            'proof_original_name' => 'original-receipt.pdf',
            'status' => 'under_review',
        ]);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post("/api/v1/agency/subscription/{$subscription->id}/proof", [
                'proof_path' => UploadedFile::fake()->create('second-receipt.pdf', 120, 'application/pdf'),
            ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['proof_path'])
            ->assertJsonPath('errors.proof_path.0', 'Your order has already been sent. Please wait for admin confirmation before uploading again.');

        $this->assertSame(1, SubscriptionPayment::query()->count());
    }

    public function test_rejected_order_can_resend_receipt_and_returns_to_under_review(): void
    {
        Storage::fake('public');

        $agency = Agency::factory()->create([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejection_reason' => 'Old receipt was invalid.',
        ]);

        $user = User::factory()->for($agency)->create();
        $subscription = Subscription::factory()->for($agency)->create([
            'status' => 'rejected',
            'price' => 149,
            'rejected_at' => now(),
            'rejection_reason' => 'Old receipt was invalid.',
            'admin_note' => 'Please upload a clearer receipt.',
        ]);

        SubscriptionPayment::query()->create([
            'subscription_id' => $subscription->id,
            'agency_id' => $agency->id,
            'amount' => 149,
            'proof_path' => 'subscriptions/proofs/rejected-receipt.pdf',
            'proof_original_name' => 'rejected-receipt.pdf',
            'status' => 'rejected',
            'admin_note' => 'Please upload a clearer receipt.',
        ]);

        $response = $this->actingAs($user)->post("/api/v1/agency/subscription/{$subscription->id}/proof", [
            'proof_path' => UploadedFile::fake()->create('new-receipt.pdf', 120, 'application/pdf'),
        ]);

        $response->assertCreated();

        $subscription->refresh();
        $agency->refresh();

        $this->assertSame('under_review', $subscription->status);
        $this->assertNull($subscription->rejection_reason);
        $this->assertNull($subscription->admin_note);
        $this->assertSame('pending', $agency->status);
        $this->assertNull($agency->rejection_reason);
        $this->assertSame(2, SubscriptionPayment::query()->count());
        $this->assertSame('under_review', SubscriptionPayment::query()->orderByDesc('id')->first()->status);
    }
}
