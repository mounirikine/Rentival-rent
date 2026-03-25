<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\BaseRequest;

class DocumentRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'documentable_type' => ['required', 'string', 'max:120'],
            'documentable_id' => ['required', 'integer'],
            'type' => ['required', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:255'],
            'file_path' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:8192'],
            'expiry_date' => ['nullable', 'date'],
            'tags' => ['nullable'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
