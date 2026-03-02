<?php

namespace src\Discount;

class DiscountManager
{
    private array $discounts;

    public function __construct(array $discounts)
    {
        $this->discounts = $discounts;
    }

    public function calculate(string $promoCode, float $subtotal, float &$deliveryCost): float
    {
        foreach ($this->discounts as $discount) {
            if ($discount->supports($promoCode)) {
                return $discount->apply($subtotal, $deliveryCost);
            }
        }

        return 0;
    }
}