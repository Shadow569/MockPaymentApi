<?php

namespace App\Api\Controllers;

use App\Api\Models\ApiKey;
use App\Api\Services\Authenticator;

class BaseController
{
    protected Authenticator $authenticator;
    protected ApiKey $apiKeyModel;

    public function __construct()
    {
        $this->authenticator = new Authenticator();
        $this->apiKeyModel = new ApiKey();
    }

    public function processRequest(array $request): void
    {
        if($this->authenticate() && method_exists($this, 'execute')){
            $this->execute($request);
        }
    }

    protected function getMerchantIdFromApiKey(): ?int
    {
        $token = $_SERVER['HTTP_API_KEY'] ?? null;
        $list = $this->apiKeyModel->list(
            [
                [
                    ['column' => 'token', 'operator' => '=', 'value' => $token]
                ]
            ]
        );

        $tokenEntry = reset($list);

        return $tokenEntry['merchant_id'];
    }

    protected function authenticate(): bool
    {
        $token = $_SERVER['HTTP_API_KEY'] ?? null;

        if(empty($token)){
            $this->jsonResponse(["message" => "Unauthorised Access!"], 400);
            return false;
        }

        if(!$this->authenticator->authenticate($token)){
            $this->jsonResponse(["message" => "Unauthorised Access!"], 400);
            return false;
        }

        return true;
    }

    public function jsonResponse(array $data, int $statusCode): void
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
    }
}