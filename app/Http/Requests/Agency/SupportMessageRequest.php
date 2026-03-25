<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\BaseRequest;

class SupportMessageRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
            'attachment_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
            'is_internal' => ['nullable', 'boolean'],
        ];
    }
}
