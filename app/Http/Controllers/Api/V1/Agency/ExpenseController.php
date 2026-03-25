<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\ExpenseRequest;
use App\Models\Expense;

class ExpenseController extends BaseCrudController
{
    protected string $model = Expense::class;

    protected array $with = ['vehicle', 'branch'];

    protected array $search = ['category', 'title', 'supplier'];

    protected array $filters = ['category', 'branch_id', 'vehicle_id'];

    protected array $fileFields = ['attachment_path' => 'expenses/receipts'];

    public function store(ExpenseRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(ExpenseRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }
}
