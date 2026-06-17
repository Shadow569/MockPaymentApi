<?php

namespace App\Payments\Tests;

use App\Payments\Models\Merchant;
use App\Payments\Services\FakeStripe;

class FakeStripeTest extends \PHPUnit\Framework\TestCase
{
    private FakeStripe $fakeStripe;
    private Merchant $merchantModel;
    public function __construct(string $name)
    {
        parent::__construct($name);
        $this->fakeStripe = new FakeStripe();
        $this->merchantModel = new Merchant();
    }

    public function testValidCard()
    {
        $stripeTestMerchant = $this->merchantModel->list([
            [
                ['column' => 'email', 'operator' => '=', 'value' => 'stripe_tester@test.com']
            ]
        ]);

        $stripeTest = reset($stripeTestMerchant);

        $this->assertSame(
            $this->fakeStripe->chargeCard(2.44, $stripeTest['id'], "1111111111111111", "07/31", "123"),
            true
        );
    }

    public function testNonExistingCard()
    {
        $stripeTestMerchant = $this->merchantModel->list([
            [
                ['column' => 'email', 'operator' => '=', 'value' => 'stripe_tester@test.com']
            ]
        ]);

        $stripeTest = reset($stripeTestMerchant);

        $this->assertSame(
            $this->fakeStripe->chargeCard(2.44, $stripeTest['id'], "2222222222222222", "01/27", "123"),
            false
        );
    }

    public function testInvalidCvv()
    {
        $stripeTestMerchant = $this->merchantModel->list([
            [
                ['column' => 'email', 'operator' => '=', 'value' => 'stripe_tester@test.com']
            ]
        ]);

        $stripeTest = reset($stripeTestMerchant);
        $this->assertSame(
            $this->fakeStripe->chargeCard(2.44, $stripeTest['id'], "1111111111111111", "07/31", "841"),
            false
        );
    }
}