<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseCrudController;
use App\Http\Requests\Admin\AdminUserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends BaseCrudController
{
    protected string $model = User::class;

    protected array $search = ['name', 'email'];

    protected function query(): Builder
    {
        return User::query()->where('is_super_admin', true);
    }

    public function store(AdminUserRequest $request)
    {
        return $this->storeValidated($request);
    }

    public function update(AdminUserRequest $request, string $id)
    {
        return $this->updateValidated($request, $id);
    }

    protected function payload(FormRequest $request, ?Model $record = null): array
    {
        $data = parent::payload($request, $record);
        $data['is_super_admin'] = true;
        $data['agency_id'] = null;

        if (empty($data['password'])) {
            unset($data['password']);
        } elseif (! Hash::isHashed($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        unset($data['role']);

        return $data;
    }

    protected function afterSave(Model $record, FormRequest $request): void
    {
        if ($role = $request->input('role', 'Super Admin')) {
            $record->syncRoles([$role]);
        }
    }
}
