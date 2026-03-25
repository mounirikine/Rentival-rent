<?php

namespace App\Http\Requests\Subscription;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class PlanSelectionRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'plan_id' => ['required', 'exists:plans,id'],
            'billing_cycle' => ['required', Rule::in(['monthly', 'yearly'])],
        ];
    }
}
