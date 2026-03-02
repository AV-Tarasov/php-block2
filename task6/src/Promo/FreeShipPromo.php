<?php

namespace Promo;

class FreeShipPromo implements PromoInterface
{
    public function getCodes(): array
    {
        // старое имя + новое
        return ['SHIPFREE', 'FREESHIP'];
    }

    public function apply(float $subtotal, float $deliveryCost): PromoResult
    {
        $result = new PromoResult($deliveryCost);
        $result->deliveryCost = 0;
        return $result;
    }
}