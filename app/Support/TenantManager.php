<?php

namespace App\Support;

use App\Models\User;

class TenantManager
{
    protected ?User $user = null;

    public function setUser(?User $user): void
    {
        $this->user = $user;
    }

    public function user(): ?User
    {
        return $this->user;
    }

    public function agencyId(): ?int
    {
        if (! $this->user || $this->user->is_super_admin) {
            return null;
        }

        return $this->user->agency_id;
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->user?->is_super_admin;
    }
}
