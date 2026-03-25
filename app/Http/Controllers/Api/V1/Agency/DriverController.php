<?php

namespace App\Http\Controllers\Api\V1\Agency;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Agency\DriverRequest;
use App\Models\Driver;

class DriverController extends BaseCrudController
{
    protected string $model = Driver::class;

    protected array $with = ['branch'];

    protected array $search = ['full_name', 'email', 'phone', 'license_number'];

    protected array $filters = ['status', 'branch_id'];

    protected array $fileFields = ['photo_path' => 'drivers/photos'];

    public function store(DriverRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(DriverRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }
}
