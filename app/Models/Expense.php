<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'agency_id',
        'branch_id',
        'vehicle_id',
        'category',
        'title',
        'amount',
        'expense_date',
        'payment_method',
        'supplier',
        'attachment_path',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expense_date' => 'date',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
