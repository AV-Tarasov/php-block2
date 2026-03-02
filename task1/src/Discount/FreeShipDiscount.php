<?php

namespace src\Discount;

class FreeShipDiscount implements DiscountInterface
{
    public function supports(string $promoCode): bool
    {
        return $promoCode === 'FREESHIP';
    }

    public function apply(float $subtotal, float &$deliveryCost): float
    {
        $deliveryCost = 0;
        return 0;
    }
}