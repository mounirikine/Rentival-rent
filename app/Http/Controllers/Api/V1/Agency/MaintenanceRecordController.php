<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\MaintenanceRecordRequest;
use App\Models\MaintenanceRecord;

class MaintenanceRecordController extends BaseCrudController
{
    protected string $model = MaintenanceRecord::class;

    protected array $with = ['vehicle', 'branch'];

    protected array $search = ['type', 'title', 'provider', 'status'];

    protected array $filters = ['status', 'vehicle_id', 'branch_id'];

    protected array $fileFields = ['invoice_attachment_path' => 'maintenance/invoices'];

    public function store(MaintenanceRecordRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(MaintenanceRecordRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }
}
