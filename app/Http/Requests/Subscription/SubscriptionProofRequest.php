<?php

namespace App\Http\Requests\Subscription;

use App\Http\Requests\BaseRequest;

class SubscriptionProofRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'transfer_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'proof_path' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:8192'],
        ];
    }
}
