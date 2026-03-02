<?php

namespace src\Pricing;
class PriceCalculator
{
    public function calculateSubtotal(array $items): float
    {
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }
        return $subtotal;
    }
}