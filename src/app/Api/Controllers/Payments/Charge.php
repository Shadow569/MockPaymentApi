<?php

namespace App\Api\Controllers\Payments;

use App\Payments\Models\Merchant;
use App\Payments\Services\FakePaypal;
use App\Payments\Services\FakeStripe;

class Charge extends \App\Api\Controllers\BaseController
{
    protected FakeStripe $fakeStripe;
    protected FakePaypal $fakePaypal;
    protected Merchant $merchantModel;

    public function __construct()
    {
        $this->fakePaypal = new FakePaypal();
        $this->fakeStripe = new FakeStripe();
        $this->merchantModel = new Merchant();
        parent::__construct();
    }

    public function execute(array $request): void
    {
        $responseData = [
            'type' => 'error',
            'message' => 'payment method not available'
        ];

        $responseCode = 400;

        $merchantId = $this->getMerchantIdFromApiKey();
        $merchant = $this->merchantModel->get($merchantId);

        if($merchant['psp'] == 'fake_stripe'){
            $isCharged = $this->fakeStripe->chargeCard($request['amount'], $merchantId, $request['card_number'], $request['expiry'], $request['cvv']);
            if(!$isCharged){
                $responseData['message'] = "Payment Declined";
            } else {
                $responseData = [
                    'type' => 'success',
                    'message' => 'Payment Approved'
                ];

                $responseCode = 200;
            }
        } elseif($merchant['psp'] == 'fake_paypal'){
            $isCharged = $this->fakePaypal->chargeAccount($request['amount'], $merchantId, $request['email'], $request['password']);
            if(!$isCharged){
                $responseData['message'] = "Payment Declined";
            } else {
                $responseData = [
                    'type' => 'success',
                    'message' => 'Payment Approved'
                ];

                $responseCode = 200;
            }
        }

        $this->jsonResponse($responseData, $responseCode);
    }

    public function validate(array $request): array
    {
        $merchantId = $this->getMerchantIdFromApiKey();
        $merchant = $this->merchantModel->get($merchantId);

        if($merchant['psp'] == 'fake_stripe'){
            return $this->fakeStripe->validateRequest($request);
        } elseif($merchant['psp'] == 'fake_paypal'){
            return $this->fakePaypal->validateRequest($request);
        }

        return [
            'success' => false,
            'message' => 'Payment method not allowed'
        ];
    }
}