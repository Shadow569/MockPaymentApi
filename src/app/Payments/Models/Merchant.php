<?php

namespace App\Payments\Models;

use App\Base\Models\BaseModel;

class Merchant extends BaseModel
{
    protected array $visibleColumns = ['id', 'email', 'psp'];
    protected array $fillableColumns = ['email', 'psp'];
    protected string $table = 'merchants';
}