<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\SettingRequest;
use App\Models\Setting;

class SettingController extends BaseCrudController
{
    protected string $model = Setting::class;

    protected array $search = ['group', 'key'];

    protected array $filters = ['group', 'is_public'];

    public function store(SettingRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(SettingRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }
}
