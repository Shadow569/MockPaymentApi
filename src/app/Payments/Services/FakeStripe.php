<?php

namespace App\Payments\Services;

use App\Payments\Models\StripeTestCard;
use App\Payments\Models\Transaction;

class FakeStripe
{
    private const REQUIRED_FIELDS_FAKE_STRIPE = ['amount','card_number', 'expiry', 'cvv'];
    protected StripeTestCard $stripeTestCardModel;
    protected Transaction $transactionModel;

    public function __construct()
    {
        $this->stripeTestCardModel = new StripeTestCard();
        $this->transactionModel = new Transaction();
    }

    public function chargeCard(float $amount, int $merchantId, string $cardNumber, string $expiry, string $cvv): bool
    {
        if(!$this->stripeTestCardModel->verifyCard($cardNumber, $expiry, $cvv)){
            $this->transactionModel->save(
                [
                    'amount' => $amount,
                    'psp' => 'fake_stripe',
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
                'psp' => 'fake_stripe',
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
        foreach (self::REQUIRED_FIELDS_FAKE_STRIPE as $field){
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

        if(!preg_match('/^[0-9]{16}$/', $request['card_number'])){
            return [
                'success' => false,
                'message' => 'Invalid Card Number',
                'error_fields' => ['card_number']
            ];
        }

        if(!preg_match('/^[0-9]{2}\/[0-9]{2}$/', $request['expiry'])){
            return [
                'success' => false,
                'message' => 'Invalid Expiration Date',
                'error_fields' => ['expiry']
            ];
        }

        if(!preg_match('/^[0-9]{3}$/', $request['cvv'])){
            return [
                'success' => false,
                'message' => 'Invalid CVV',
                'error_fields' => ['expiry']
            ];
        }

        return [
            'success' => true
        ];
    }
}