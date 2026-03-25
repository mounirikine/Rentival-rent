<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Admin\AgencyRequest;
use App\Models\Agency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class AgencyController extends BaseCrudController
{
    protected string $model = Agency::class;

    protected array $with = ['currentSubscription.plan', 'users'];

    protected array $search = ['name', 'slug', 'owner_name', 'email', 'city'];

    protected array $filters = ['status'];

    protected array $fileFields = ['logo_path' => 'agencies/logos'];

    public function store(AgencyRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(AgencyRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }

    protected function payload(FormRequest $request, ?Model $record = null): array
    {
        $data = parent::payload($request, $record);
        $data['uuid'] = $record?->uuid ?? (string) Str::uuid();

        return $data;
    }
}
