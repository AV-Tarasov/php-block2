<?php

namespace Promo;

class PromoEngine
{
    private array $promos = [];

    public function register(PromoInterface $promo): void
    {
        foreach ($promo->getCodes() as $code) {
            $this->promos[$code] = $promo;
        }
    }

    public function applyPromos(string $promoString, float $subtotal, float $deliveryCost): PromoResult
    {
        $result = new PromoResult($deliveryCost);

        if ($promoString === '') {
            return $result;
        }

        $normalized = str_replace('|', ',', strtoupper($promoString));
        $codes = array_map('trim', explode(',', $normalized));

        $codes = array_slice($codes, 0, 2);

        foreach ($codes as $code) {
            if (!isset($this->promos[$code])) {
                continue;
            }

            $promo = $this->promos[$code];
            $promoResult = $promo->apply($subtotal, $result->deliveryCost);

            $result->discount += $promoResult->discount;
            $result->deliveryCost = $promoResult->deliveryCost;
        }

        return $result;
    }
}