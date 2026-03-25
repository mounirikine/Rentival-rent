<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contract extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'agency_id',
        'branch_id',
        'reservation_id',
        'client_id',
        'vehicle_id',
        'driver_id',
        'contract_number',
        'start_datetime',
        'end_datetime',
        'terms',
        'subtotal',
        'tax',
        'extra_fees',
        'deposit',
        'total',
        'outstanding_balance',
        'status',
        'signed_at',
        'signed_contract_path',
        'template_locale',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'extra_fees' => 'decimal:2',
            'deposit' => 'decimal:2',
            'total' => 'decimal:2',
            'outstanding_balance' => 'decimal:2',
            'signed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function depositRecord(): HasOne
    {
        return $this->hasOne(Deposit::class);
    }

    public function checkout(): HasOne
    {
        return $this->hasOne(Checkout::class);
    }

    public function checkin(): HasOne
    {
        return $this->hasOne(Checkin::class);
    }
}
