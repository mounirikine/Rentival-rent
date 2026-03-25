<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Deposit extends TenantModel
{
    protected $fillable = [
        'agency_id',
        'contract_id',
        'client_id',
        'vehicle_id',
        'amount',
        'method',
        'collected_at',
        'returned_at',
        'returned_amount',
        'deduction_amount',
        'deduction_reason',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'returned_amount' => 'decimal:2',
            'deduction_amount' => 'decimal:2',
            'collected_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
