<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleDocument extends TenantModel
{
    protected $fillable = [
        'agency_id',
        'vehicle_id',
        'type',
        'title',
        'file_path',
        'issued_at',
        'expiry_date',
        'reminder_days_before',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'expiry_date' => 'date',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
