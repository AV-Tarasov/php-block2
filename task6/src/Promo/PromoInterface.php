<?php

namespace Promo;

interface PromoInterface
{
    public function getCodes(): array;

    public function apply(float $subtotal, float $deliveryCost): PromoResult;
}