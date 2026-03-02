<?php

namespace src\Service;


use src\Delivery\DeliveryCalculator;
use src\Discount\DiscountManager;
use src\Pricing\PriceCalculator;
use src\Repository\OrderRepository;
use src\Tax\TaxCalculator;
use src\Validation\OrderValidator;

class OrderService
{
    public function __construct(
        private OrderValidator     $validator,
        private PriceCalculator    $priceCalculator,
        private DeliveryCalculator $deliveryCalculator,
        private DiscountManager    $discountManager,
        private TaxCalculator      $taxCalculator,
        private OrderRepository    $repository,
        private array              $notifiers
    )
    {
    }

    public function createOrder(array $input): array
    {
        $this->validator->validate($input);

        $items = $input['items'];
        $subtotal = $this->priceCalculator->calculateSubtotal($items);

        $deliveryType = $input['delivery']['type'] ?? 'courier';
        $address = $input['delivery']['address'] ?? null;

        $deliveryCost = $this->deliveryCalculator
            ->calculate($deliveryType, $subtotal, $address);

        $promoCode = strtoupper(trim($input['promoCode'] ?? ''));

        $discount = $this->discountManager
            ->calculate($promoCode, $subtotal, $deliveryCost);

        $tax = $this->taxCalculator->calculate($subtotal, $discount);

        $total = max(0, ($subtotal - $discount) + $tax + $deliveryCost);

        $order = [
            'id' => uniqid(),
            'items' => $items,
            'pricing' => [
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'delivery' => $deliveryCost,
                'total' => $total,
            ]
        ];

        $this->repository->save($order);

        foreach ($this->notifiers as $notifier) {
            $notifier->notify($order);
        }

        return $order;
    }
}