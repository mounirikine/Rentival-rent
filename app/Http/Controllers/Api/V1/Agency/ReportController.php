<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Controller;
use App\Services\ReportExportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function export(Request $request, ReportExportService $reportExportService)
    {
        return $reportExportService->export(
            $request->string('type', 'reservations')->toString(),
            $request->string('format', 'csv')->toString()
        );
    }
}
