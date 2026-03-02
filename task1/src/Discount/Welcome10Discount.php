<?php

namespace src\Discount;

class Welcome10Discount implements DiscountInterface
{
    public function supports(string $promoCode): bool
    {
        return $promoCode === 'WELCOME10';
    }

    public function apply(float $subtotal, float &$deliveryCost): float
    {
        return $subtotal * 0.10;
    }
}