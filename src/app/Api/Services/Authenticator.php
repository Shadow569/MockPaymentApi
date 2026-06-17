<?php

namespace App\Api\Services;

use App\Api\Models\ApiKey;

class Authenticator
{
    protected ApiKey $apiKeyModel;

    public function __construct()
    {
        $this->apiKeyModel = new ApiKey();
    }

    public function authenticate(string $apiKey): bool
    {
        return $this->apiKeyModel->verifyApiKey($apiKey);
    }
}