<?php

namespace App\Payments\Models;

use App\Base\Models\BaseModel;

class PaypalTestAccount extends BaseModel
{
    protected array $visibleColumns = ['id', 'email', 'password'];
    protected array $fillableColumns = ['email', 'password'];
    protected string $table = 'paypal_test_accounts';

    public function verifyAccount(string $accountEmail, string $password): bool
    {
        $results = $this->list([
            [
                ['column' => 'email', 'operator' => '=', 'value' => $accountEmail]
            ]
        ]);

        if(empty($results)){
            return false;
        }

        $account = reset($results);

        return password_verify($password, $account['password']);
    }
}