<?php

namespace Promo;

class PromoResult
{
    public float $discount = 0;
    public float $deliveryCost;

    public function __construct(float $deliveryCost)
    {
        $this->deliveryCost = $deliveryCost;
    }
}