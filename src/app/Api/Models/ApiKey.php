<?php

namespace App\Api\Models;

use App\Base\Models\BaseModel;

class ApiKey extends BaseModel
{
    protected array $visibleColumns = ['id', 'token', 'active', 'merchant_id', 'valid_until'];
    protected array $fillableColumns = ['token', 'active', 'merchant_id', 'valid_until'];
    protected string $table = 'api_keys';

    public function verifyApiKey(string $key): bool
    {
        $listResults = $this->list(
            [
                [
                    ['column' => 'token', 'operator' => '=', 'value' => $key]
                ]
            ]
        );

        if(empty($listResults)){
            return false;
        }

        $apiKey = reset($listResults);

        if($apiKey['active'] === 0){
            return false;
        }

        if(empty($apiKey['valid_until'])){
            return true;
        }

        $currentDate = new \DateTime();
        $validUntilDate = new \DateTime($apiKey['valid_until']);

        return ($validUntilDate >= $currentDate);
    }
}