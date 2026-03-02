<?php

class OrderCalculator
{
    public function calculate(Order $order, $items, $promo, $tax)
    {
        foreach ($items as $item) {
            $order->addItem(
                isset($item['price']) ? (float)$item['price'] : 0,
                isset($item['qty']) ? (int)$item['qty'] : 1
            );
        }

        $order->applyPromo($promo);
        $order->calculateTotals($tax);
    }
}