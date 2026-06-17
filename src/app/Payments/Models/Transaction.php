<?php

namespace App\Payments\Models;

use App\Base\Models\BaseModel;

class Transaction extends BaseModel
{
    protected array $visibleColumns = ['id', 'amount', 'psp', 'status', 'transaction_date', 'merchant_id'];
    protected array $fillableColumns = ['amount', 'psp', 'status', 'transaction_date', 'merchant_id'];
    protected string $table = 'transactions';
}