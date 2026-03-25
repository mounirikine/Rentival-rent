<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Checkout extends TenantModel
{
    protected $fillable = [
        'agency_id',
        'contract_id',
        'created_by',
        'departure_mileage',
        'fuel_level',
        'accessories_checklist',
        'existing_damages_notes',
        'photos',
        'signed_by_client',
        'signed_by_agent',
        'checked_out_at',
    ];

    protected function casts(): array
    {
        return [
            'accessories_checklist' => 'array',
            'photos' => 'array',
            'signed_by_client' => 'boolean',
            'signed_by_agent' => 'boolean',
            'checked_out_at' => 'datetime',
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
