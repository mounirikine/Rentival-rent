<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportTicket extends TenantModel
{
    use SoftDeletes;

    protected $fillable = [
        'agency_id',
        'user_id',
        'assigned_to',
        'subject',
        'category',
        'priority',
        'status',
        'message',
        'attachment_path',
        'admin_note',
        'last_replied_at',
    ];

    protected function casts(): array
    {
        return [
            'last_replied_at' => 'datetime',
        ];
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportMessage::class);
    }
}
