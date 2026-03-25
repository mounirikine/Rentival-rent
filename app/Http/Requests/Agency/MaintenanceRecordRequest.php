<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\BaseRequest;

class MaintenanceRecordRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'branch_id' => ['nullable', 'exists:branches,id'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'type' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'provider' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'status' => ['nullable', 'string', 'max:50'],
            'invoice_attachment_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
            'reminder_at' => ['nullable', 'date'],
        ];
    }
}
