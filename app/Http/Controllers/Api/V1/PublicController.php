<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\ContactRequest;
use App\Http\Resources\EntityResource;
use App\Models\Plan;
use App\Models\SupportTicket;

class PublicController extends Controller
{
    public function plans()
    {
        return response()->json([
            'data' => EntityResource::collection(Plan::query()->where('is_active', true)->get()),
            'bank_details' => config('rentiva.bank_transfer'),
        ]);
    }

    public function bankDetails()
    {
        return response()->json([
            'data' => config('rentiva.bank_transfer'),
        ]);
    }

    public function contact(ContactRequest $request)
    {
        SupportTicket::query()->create([
            'subject' => $request->string('subject')->toString(),
            'category' => 'public-contact',
            'priority' => 'medium',
            'status' => 'open',
            'message' => "{$request->string('name')->toString()} ({$request->string('email')->toString()})\n\n".$request->string('message')->toString(),
        ]);

        return response()->json([
            'message' => 'Your message has been sent successfully.',
        ], 201);
    }
}
