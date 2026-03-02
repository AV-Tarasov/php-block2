<?php

namespace Promo;

class Welcome10Promo implements PromoInterface
{
    public function getCodes(): array
    {
        return ['WELCOME10'];
    }

    public function apply(float $subtotal, float $deliveryCost): PromoResult
    {
        $result = new PromoResult($deliveryCost);
        $result->discount = $subtotal * 0.10;
        return $result;
    }
}