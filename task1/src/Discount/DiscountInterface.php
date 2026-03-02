<?php

namespace src\Discount;

interface DiscountInterface
{
    public function supports(string $promoCode): bool;

    public function apply(float $subtotal, float &$deliveryCost): float;
}