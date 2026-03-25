<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Admin\PlanRequest;
use App\Models\Plan;

class PlanController extends BaseCrudController
{
    protected string $model = Plan::class;

    protected array $search = ['name', 'slug'];

    public function store(PlanRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(PlanRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }
}
