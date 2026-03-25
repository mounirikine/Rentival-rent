<?php

namespace App\Models\Concerns;

use App\Support\TenantManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait TenantScoped
{
    public static function bootTenantScoped(): void
    {
        static::addGlobalScope('agency', function (Builder $builder) {
            if (app()->runningInConsole() || ! app()->bound(TenantManager::class)) {
                return;
            }

            $agencyId = app(TenantManager::class)->agencyId();

            if ($agencyId) {
                $builder->where($builder->getModel()->getTable().'.agency_id', $agencyId);
            }
        });

        static::creating(function (Model $model) {
            if (! app()->bound(TenantManager::class)) {
                return;
            }

            $agencyId = app(TenantManager::class)->agencyId();

            if ($agencyId && empty($model->agency_id)) {
                $model->agency_id = $agencyId;
            }
        });
    }
}
