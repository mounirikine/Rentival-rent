<?php

namespace App\Models;

use App\Models\Concerns\TenantScoped;

abstract class TenantModel extends BaseModel
{
    use TenantScoped;
}
