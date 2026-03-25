<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agency extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'name',
        'slug',
        'owner_name',
        'email',
        'phone',
        'country',
        'city',
        'address',
        'logo_path',
        'tax_number',
        'language',
        'currency',
        'timezone',
        'bank_details',
        'invoice_settings',
        'branding_settings',
        'tax_settings',
        'terms_conditions',
        'contract_clauses',
        'status',
        'activated_at',
        'suspended_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'bank_details' => 'array',
            'invoice_settings' => 'array',
            'branding_settings' => 'array',
            'tax_settings' => 'array',
            'activated_at' => 'datetime',
            'suspended_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function currentSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function settings(): HasMany
    {
        return $this->hasMany(Setting::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }
}
