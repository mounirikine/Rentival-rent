<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'branch_id' => ['nullable', 'exists:branches,id'],
            'type' => ['required', Rule::in(['individual', 'company'])],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'date_of_birth' => ['nullable', 'date'],
            'nationality' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'id_card_number' => ['nullable', 'string', 'max:120'],
            'passport_number' => ['nullable', 'string', 'max:120'],
            'driving_license_number' => ['nullable', 'string', 'max:120'],
            'license_expiry_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
            'is_blacklisted' => ['nullable', 'boolean'],
            'trust_score' => ['nullable', 'integer', 'between:0,100'],
            'profile_photo_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'tax_number' => ['nullable', 'string', 'max:120'],
            'company_address' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ];
    }
}
