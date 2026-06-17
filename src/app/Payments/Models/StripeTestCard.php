<?php

namespace App\Payments\Models;

use App\Base\Models\BaseModel;

class StripeTestCard extends BaseModel
{
    protected array $visibleColumns = ['id', 'card_number', 'expiry', 'cvv'];
    protected array $fillableColumns = ['card_number', 'expiry', 'cvv'];
    protected string $table = 'stripe_test_cards';

    public function verifyCard(string $cardNumber, string $expiry, string $cvv): bool
    {
        $cardResults = $this->list(
            [
                [
                    ['column' => 'card_number', 'operator' => '=', 'value' => $cardNumber],
                    ['column' => 'expiry', 'operator' => '=', 'value' => $expiry],
                    ['column' => 'cvv', 'operator' => '=', 'value' => $cvv]
                ]
            ]
        );

        if(empty($cardResults)){
            return false;
        }

        //card with the supplied number exists
        //check if expired

        $card = reset($cardResults);

        $expiry = \DateTime::createFromFormat("d/m/y", "01/{$card['expiry']}");

        return $expiry >= (new \DateTime());
    }
}