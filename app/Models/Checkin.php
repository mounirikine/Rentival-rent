<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Checkin extends TenantModel
{
    protected $fillable = [
        'agency_id',
        'contract_id',
        'created_by',
        'return_mileage',
        'fuel_level',
        'new_damages',
        'missing_accessories',
        'delay_fees',
        'extra_mileage_fees',
        'fuel_charge',
        'cleaning_fee',
        'total_penalties',
        'photos',
        'signed_by_client',
        'signed_by_agent',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'delay_fees' => 'decimal:2',
            'extra_mileage_fees' => 'decimal:2',
            'fuel_charge' => 'decimal:2',
            'cleaning_fee' => 'decimal:2',
            'total_penalties' => 'decimal:2',
            'photos' => 'array',
            'signed_by_client' => 'boolean',
            'signed_by_agent' => 'boolean',
            'checked_in_at' => 'datetime',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
