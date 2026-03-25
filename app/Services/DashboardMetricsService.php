<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\Contract;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Reservation;
use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\Vehicle;

class DashboardMetricsService
{
    public function superAdmin(): array
    {
        return [
            'total_agencies' => Agency::count(),
            'active_agencies' => Agency::where('status', 'active')->count(),
            'pending_agencies' => Agency::where('status', 'pending')->count(),
            'suspended_agencies' => Agency::where('status', 'suspended')->count(),
            'pending_payment_proofs' => SubscriptionPayment::where('status', 'under_review')->count(),
            'monthly_recurring_revenue_estimate' => Subscription::where('status', 'active')
                ->where('billing_cycle', 'monthly')
                ->sum('price'),
            'yearly_recurring_revenue_estimate' => Subscription::where('status', 'active')
                ->where('billing_cycle', 'yearly')
                ->sum('price'),
            'recent_signups' => Agency::latest()->take(5)->get(),
        ];
    }

    public function agency(Agency $agency): array
    {
        return [
            'total_vehicles' => Vehicle::count(),
            'available_vehicles' => Vehicle::where('status', 'available')->count(),
            'rented_vehicles' => Vehicle::where('status', 'rented')->count(),
            'vehicles_in_maintenance' => Vehicle::where('status', 'maintenance')->count(),
            'today_reservations' => Reservation::whereDate('pickup_date', now())->count(),
            'active_contracts' => Contract::where('status', 'active')->count(),
            'pending_payments' => \App\Models\Payment::whereIn('status', ['pending', 'partial'])->sum('amount'),
            'pending_deposit_returns' => Deposit::whereIn('status', ['collected', 'partially_returned'])->count(),
            'monthly_revenue' => \App\Models\Payment::whereMonth('payment_date', now()->month)->sum('amount'),
            'yearly_revenue' => \App\Models\Payment::whereYear('payment_date', now()->year)->sum('amount'),
            'expenses_total' => Expense::whereYear('expense_date', now()->year)->sum('amount'),
            'subscription' => $agency->currentSubscription,
        ];
    }
}
