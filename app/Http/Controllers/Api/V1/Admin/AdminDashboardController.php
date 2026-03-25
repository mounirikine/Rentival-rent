<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardMetricsService;

class AdminDashboardController extends Controller
{
    public function __invoke(DashboardMetricsService $dashboardMetricsService)
    {
        return response()->json([
            'data' => $dashboardMetricsService->superAdmin(),
        ]);
    }
}
