<?php

namespace src\Delivery;

class DeliveryCalculator
{
    public function calculate(string $type, float $subtotal, ?string $address = null): float
    {
        if ($type === 'courier') {
            return $subtotal >= 1000 ? 0 : 199;
        }
        if ($type === 'pickup') {
            return 0;
        }
        if ($type === 'post') {
            return 299;
        }
        return 199; // fallback
    }
}