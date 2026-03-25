<?php

namespace App\Http\Requests\Admin;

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
            'assigned_to' => ['nullable', 'exists:users,id'],
            'admin_note' => ['nullable', 'string'],
            'attachment_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
        ];
    }
}
