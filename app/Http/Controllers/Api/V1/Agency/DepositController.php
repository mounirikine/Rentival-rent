<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\DepositRequest;
use App\Models\Deposit;

class DepositController extends BaseCrudController
{
    protected string $model = Deposit::class;

    protected array $with = ['contract', 'client', 'vehicle'];

    protected array $search = ['method', 'status'];

    protected array $filters = ['status', 'vehicle_id', 'client_id'];

    public function store(DepositRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(DepositRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }
}
