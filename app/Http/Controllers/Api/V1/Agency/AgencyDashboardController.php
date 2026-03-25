<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Controller;
use App\Services\DashboardMetricsService;
use Illuminate\Http\Request;

class AgencyDashboardController extends Controller
{
    public function __invoke(Request $request, DashboardMetricsService $dashboardMetricsService)
    {
        return response()->json([
            'data' => $dashboardMetricsService->agency($request->user()->agency),
        ]);
    }
}
