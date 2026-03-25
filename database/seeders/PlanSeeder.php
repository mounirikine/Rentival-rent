<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $timestamp = now();

        $plans = collect($this->plans())
            ->map(fn (array $plan) => [
                ...$plan,
                'feature_flags' => json_encode($plan['feature_flags']),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ])
            ->all();

        Plan::query()->upsert(
            $plans,
            ['slug'],
            [
                'name',
                'monthly_price',
                'yearly_price',
                'vehicle_limit',
                'user_limit',
                'branch_limit',
                'storage_limit',
                'feature_flags',
                'description',
                'is_active',
                'updated_at',
            ]
        );
    }

    /**
     * Canonical SaaS plans used by the public pricing page and subscription flow.
     */
    private function plans(): array
    {
        return [
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'monthly_price' => 99.00,
                'yearly_price' => 999.00,
                'vehicle_limit' => 15,
                'user_limit' => 5,
                'branch_limit' => 1,
                'storage_limit' => 20,
                'feature_flags' => [
                    'client_management' => true,
                    'fleet_management' => true,
                    'reservations' => true,
                    'contracts' => true,
                    'payments' => true,
                    'documents' => true,
                    'reports' => true,
                    'exports' => false,
                    'multi_branch' => false,
                    'priority_support' => false,
                ],
                'description' => 'For small rental agencies launching with essential fleet, reservation, and billing workflows.',
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'monthly_price' => 179.00,
                'yearly_price' => 1790.00,
                'vehicle_limit' => 60,
                'user_limit' => 20,
                'branch_limit' => 5,
                'storage_limit' => 100,
                'feature_flags' => [
                    'client_management' => true,
                    'fleet_management' => true,
                    'reservations' => true,
                    'contracts' => true,
                    'payments' => true,
                    'documents' => true,
                    'reports' => true,
                    'exports' => true,
                    'multi_branch' => true,
                    'maintenance' => true,
                    'drivers' => true,
                    'priority_support' => false,
                ],
                'description' => 'For growing agencies that need multi-branch operations, richer reporting, and full day-to-day control.',
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'slug' => 'premium',
                'monthly_price' => 299.00,
                'yearly_price' => 2990.00,
                'vehicle_limit' => 200,
                'user_limit' => 100,
                'branch_limit' => 20,
                'storage_limit' => 250,
                'feature_flags' => [
                    'client_management' => true,
                    'fleet_management' => true,
                    'reservations' => true,
                    'contracts' => true,
                    'payments' => true,
                    'documents' => true,
                    'reports' => true,
                    'exports' => true,
                    'multi_branch' => true,
                    'maintenance' => true,
                    'drivers' => true,
                    'custom_branding' => true,
                    'advanced_analytics' => true,
                    'audit_logs' => true,
                    'priority_support' => true,
                ],
                'description' => 'For established rental companies that need advanced analytics, priority support, and higher operational limits.',
                'is_active' => true,
            ],
        ];
    }
}
