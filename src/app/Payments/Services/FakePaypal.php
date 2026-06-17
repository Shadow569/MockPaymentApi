<?php

namespace App\Payments\Services;

use App\Payments\Models\PaypalTestAccount;
use App\Payments\Models\Transaction;

class FakePaypal
{
    private const REQUIRED_FIELDS_FAKE_PAYPAL = ['amount','email', 'password'];
    protected PaypalTestAccount $paypalTestAccountModel;
    protected Transaction $transactionModel;

    public function __construct()
    {
        $this->paypalTestAccountModel = new PaypalTestAccount();
        $this->transactionModel = new Transaction();
    }

    public function chargeAccount(float $amount, int $merchantId, string $email, string $password): bool
    {
        if(!$this->paypalTestAccountModel->verifyAccount($email, $password)){
            $this->transactionModel->save(
                [
                    'amount' => $amount,
                    'psp' => 'fake_paypal',
                    'status' => 'rejected',
                    'transaction_date' => (new \DateTime())->format('Y-m-d'),
                    'merchant_id' => $merchantId
                ]
            );
            return false;
        }

        $this->transactionModel->save(
            [
                'amount' => $amount,
                'psp' => 'fake_paypal',
                'status' => 'approved',
                'transaction_date' => (new \DateTime())->format('Y-m-d'),
                'merchant_id' => $merchantId
            ]
        );

        return true;
    }

    public function validateRequest(array $request): array
    {
        $emptyRequiredFields = [];
        foreach (self::REQUIRED_FIELDS_FAKE_PAYPAL as $field){
            if(empty($request[$field])){
                $emptyRequiredFields[] = $field;
            }
        }
        if(!empty($emptyRequiredFields)){
            return [
                'success' => false,
                'message' => 'Some necessary fields are not filled',
                'error_fields' => $emptyRequiredFields
            ];
        }

        return [
            'success' => true
        ];
    }
}