<?php

namespace App\Payments\Tests;

use App\Payments\Models\Merchant;
use App\Payments\Services\FakePaypal;
use App\Payments\Services\FakeStripe;

class FakePaypalTest extends \PHPUnit\Framework\TestCase
{
    private FakePaypal $fakePaypal;
    private Merchant $merchantModel;
    public function __construct(string $name)
    {
        parent::__construct($name);
        $this->fakePaypal = new FakePaypal();
        $this->merchantModel = new Merchant();
    }

    public function testValidAccount()
    {
        $paypalTestMerchant = $this->merchantModel->list([
            [
                ['column' => 'email', 'operator' => '=', 'value' => 'paypal_tester@test.com']
            ]
        ]);

        $paypalTest = reset($paypalTestMerchant);

        $this->assertSame(
            $this->fakePaypal->chargeAccount(2.44, $paypalTest['id'], "test@gmail.com", "test123"),
            true
        );
    }

    public function testNonExistingAccount()
    {
        $paypalTestMerchant = $this->merchantModel->list([
            [
                ['column' => 'email', 'operator' => '=', 'value' => 'paypal_tester@test.com']
            ]
        ]);

        $paypalTest = reset($paypalTestMerchant);

        $this->assertSame(
            $this->fakePaypal->chargeAccount(2.44, $paypalTest['id'], "test_non_exist@gmail.com", "test123"),
            false
        );
    }

    public function testInvalidPassword()
    {
        $paypalTestMerchant = $this->merchantModel->list([
            [
                ['column' => 'email', 'operator' => '=', 'value' => 'paypal_tester@test.com']
            ]
        ]);

        $paypalTest = reset($paypalTestMerchant);

        $this->assertSame(
            $this->fakePaypal->chargeAccount(2.44, $paypalTest['id'], "test@gmail.com", "wrongpass"),
            false
        );
    }
}