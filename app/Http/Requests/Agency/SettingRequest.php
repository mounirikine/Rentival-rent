<?php

namespace App\Http\Requests\Agency;

use App\Http\Requests\BaseRequest;

class SettingRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'group' => ['required', 'string', 'max:120'],
            'key' => ['required', 'string', 'max:120'],
            'value' => ['nullable'],
            'is_public' => ['nullable', 'boolean'],
        ];
    }
}
