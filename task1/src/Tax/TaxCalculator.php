<?php

namespace src\Tax;
class TaxCalculator
{
    public function calculate(float $subtotal, float $discount): float
    {
        return ($subtotal - $discount) * 0.05;
    }
}