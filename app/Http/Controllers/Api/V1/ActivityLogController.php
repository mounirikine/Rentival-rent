<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::query()->with(['causer', 'subject'])->latest();

        if ($request->user()?->agency_id && ! $request->user()?->is_super_admin) {
            $query->where(function ($builder) use ($request) {
                $builder
                    ->where('properties->agency_id', $request->user()->agency_id)
                    ->orWhere('causer_id', $request->user()->id);
            });
        }

        return response()->json([
            'data' => $query->paginate((int) $request->integer('per_page', 20)),
        ]);
    }
}
