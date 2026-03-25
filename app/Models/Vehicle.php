<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vehicle extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'agency_id',
        'branch_id',
        'brand',
        'model',
        'version',
        'year',
        'plate_number',
        'vin',
        'color',
        'fuel_type',
        'transmission',
        'mileage',
        'seats',
        'category',
        'daily_price',
        'weekly_price',
        'monthly_price',
        'default_deposit_amount',
        'status',
        'description',
        'thumbnail_path',
        'gallery_images',
    ];

    protected function casts(): array
    {
        return [
            'daily_price' => 'decimal:2',
            'weekly_price' => 'decimal:2',
            'monthly_price' => 'decimal:2',
            'default_deposit_amount' => 'decimal:2',
            'gallery_images' => 'array',
        ];
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(VehicleDocument::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
