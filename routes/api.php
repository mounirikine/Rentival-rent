<?php

use App\Http\Controllers\Api\V1\ActivityLogController;
use App\Http\Controllers\Api\V1\Admin\AdminDashboardController;
use App\Http\Controllers\Api\V1\Admin\AdminUserController;
use App\Http\Controllers\Api\V1\Admin\AgencyController as AdminAgencyController;
use App\Http\Controllers\Api\V1\Admin\PlanController;
use App\Http\Controllers\Api\V1\Admin\SubscriptionReviewController;
use App\Http\Controllers\Api\V1\Admin\SupportTicketController as AdminSupportTicketController;
use App\Http\Controllers\Api\V1\Agency\AgencyDashboardController;
use App\Http\Controllers\Api\V1\Agency\BranchController;
use App\Http\Controllers\Api\V1\Agency\ClientController;
use App\Http\Controllers\Api\V1\Agency\ContractController;
use App\Http\Controllers\Api\V1\Agency\DepositController;
use App\Http\Controllers\Api\V1\Agency\DocumentController;
use App\Http\Controllers\Api\V1\Agency\DriverController;
use App\Http\Controllers\Api\V1\Agency\ExpenseController;
use App\Http\Controllers\Api\V1\Agency\MaintenanceRecordController;
use App\Http\Controllers\Api\V1\Agency\PaymentController;
use App\Http\Controllers\Api\V1\Agency\ReportController;
use App\Http\Controllers\Api\V1\Agency\ReservationController;
use App\Http\Controllers\Api\V1\Agency\SettingController;
use App\Http\Controllers\Api\V1\Agency\SubscriptionController;
use App\Http\Controllers\Api\V1\Agency\SupportTicketController as AgencySupportTicketController;
use App\Http\Controllers\Api\V1\Agency\UserController as AgencyUserController;
use App\Http\Controllers\Api\V1\Agency\VehicleController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\PublicController;
use App\Http\Controllers\Api\V1\SupportMessageController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/public/plans', [PublicController::class, 'plans']);
    Route::get('/public/bank-details', [PublicController::class, 'bankDetails']);
    Route::post('/public/contact', [PublicController::class, 'contact']);

    Route::middleware('web')->group(function () {
        Route::post('/auth/register', [AuthController::class, 'register']);
        Route::post('/auth/login', [AuthController::class, 'login']);
        Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('/auth/reset-password', [AuthController::class, 'resetPassword']);

        Route::middleware(['auth:sanctum', 'tenant.context'])->group(function () {
            Route::post('/auth/logout', [AuthController::class, 'logout']);
            Route::get('/auth/me', [AuthController::class, 'me']);
            Route::post('/auth/profile', [AuthController::class, 'updateProfile']);

            Route::get('/notifications', [NotificationController::class, 'index']);
            Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);

            Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:view activity logs');
            Route::post('/support-tickets/{ticketId}/messages', [SupportMessageController::class, 'store'])->middleware('permission:manage support tickets');

            Route::prefix('admin')->middleware('super.admin')->group(function () {
                Route::get('/dashboard', AdminDashboardController::class);
                Route::apiResource('agencies', AdminAgencyController::class);
                Route::apiResource('plans', PlanController::class);
                Route::apiResource('support-tickets', AdminSupportTicketController::class);
                Route::apiResource('admin-users', AdminUserController::class);
                Route::get('/subscriptions', [SubscriptionReviewController::class, 'index']);
                Route::get('/subscriptions/{id}', [SubscriptionReviewController::class, 'show']);
                Route::post('/subscriptions/{id}/review', [SubscriptionReviewController::class, 'review']);
            });

            Route::prefix('agency')->group(function () {
                Route::middleware('permission:manage subscriptions')->group(function () {
                    Route::get('/subscription', [SubscriptionController::class, 'current']);
                    Route::post('/subscription/select-plan', [SubscriptionController::class, 'selectPlan']);
                    Route::post('/subscription/{id}/proof', [SubscriptionController::class, 'submitProof']);
                });

                Route::apiResource('support-tickets', AgencySupportTicketController::class)->middleware('permission:manage support tickets');

                Route::middleware('subscription.active')->group(function () {
                    Route::get('/dashboard', AgencyDashboardController::class)->middleware('permission:view dashboard');
                    Route::get('/reservations/availability', [ReservationController::class, 'availability'])->middleware('permission:manage reservations');
                    Route::get('/contracts/{id}/pdf', [ContractController::class, 'pdf'])->middleware('permission:manage contracts');
                    Route::get('/payments/{id}/receipt', [PaymentController::class, 'receipt'])->middleware('permission:manage payments');
                    Route::get('/reports/export', [ReportController::class, 'export'])->middleware('permission:manage reports');

                    Route::apiResource('branches', BranchController::class)->middleware('permission:manage branches');
                    Route::apiResource('users', AgencyUserController::class)->middleware('permission:manage users');
                    Route::apiResource('clients', ClientController::class)->middleware('permission:manage clients');
                    Route::apiResource('vehicles', VehicleController::class)->middleware('permission:manage vehicles');
                    Route::apiResource('reservations', ReservationController::class)->middleware('permission:manage reservations');
                    Route::apiResource('contracts', ContractController::class)->middleware('permission:manage contracts');
                    Route::apiResource('payments', PaymentController::class)->middleware('permission:manage payments');
                    Route::apiResource('deposits', DepositController::class)->middleware('permission:manage deposits');
                    Route::apiResource('maintenance-records', MaintenanceRecordController::class)->middleware('permission:manage maintenance');
                    Route::apiResource('drivers', DriverController::class)->middleware('permission:manage drivers');
                    Route::apiResource('expenses', ExpenseController::class)->middleware('permission:manage expenses');
                    Route::apiResource('documents', DocumentController::class)->middleware('permission:manage documents');
                    Route::apiResource('settings', SettingController::class)->middleware('permission:manage settings');
                });
            });
        });
    });
});
