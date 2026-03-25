<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateProfileRequest extends BaseRequest
{
    public function rules(): array
    {
        $user = $this->user();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'avatar_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'agency_name' => ['nullable', 'string', 'max:255'],
            'agency_email' => ['nullable', 'email', 'max:255', Rule::unique('agencies', 'email')->ignore($user?->agency_id)],
            'agency_phone' => ['nullable', 'string', 'max:40'],
            'agency_country' => ['nullable', 'string', 'max:120'],
            'agency_city' => ['nullable', 'string', 'max:120'],
            'agency_address' => ['nullable', 'string', 'max:255'],
            'agency_language' => ['nullable', 'string', 'max:20'],
            'agency_currency' => ['nullable', 'string', 'max:20'],
            'agency_timezone' => ['nullable', 'string', 'max:120'],
            'agency_logo_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ];
    }
}
