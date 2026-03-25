<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\BaseRequest;

class DepositRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'contract_id' => ['required', 'exists:contracts,id'],
            'client_id' => ['required', 'exists:clients,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'method' => ['required', 'string', 'max:120'],
            'collected_at' => ['nullable', 'date'],
            'returned_at' => ['nullable', 'date'],
            'returned_amount' => ['nullable', 'numeric', 'min:0'],
            'deduction_amount' => ['nullable', 'numeric', 'min:0'],
            'deduction_reason' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
        ];
    }
}
