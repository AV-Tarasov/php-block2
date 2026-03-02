<?php

namespace src\Discount;

class VipDiscount
{
    public function supports(string $promoCode): bool
    {
        return $promoCode === 'VIP';
    }

    public function apply(float $subtotal, float &$deliveryCost): float
    {
        return $subtotal >= 2000 ? 300 : 100;
    }
}