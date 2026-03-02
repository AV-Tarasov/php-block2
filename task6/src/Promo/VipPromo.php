<?php

namespace Promo;

class VipPromo implements PromoInterface
{
    public function getCodes(): array
    {
        return ['VIP'];
    }

    public function apply(float $subtotal, float $deliveryCost): PromoResult
    {
        $result = new PromoResult($deliveryCost);

        if ($subtotal >= 2000) {
            $result->discount = 300;
        } else {
            $result->discount = 100;
        }

        return $result;
    }
}