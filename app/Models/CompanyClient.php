<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyClient extends TenantModel
{
    protected $fillable = [
        'agency_id',
        'client_id',
        'company_name',
        'tax_number',
        'company_address',
        'contact_person',
        'contact_phone',
        'contact_email',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}
