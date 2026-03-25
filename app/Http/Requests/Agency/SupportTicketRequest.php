<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\BaseRequest;

class SupportTicketRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'priority' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string'],
            'attachment_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
        ];
    }
}
