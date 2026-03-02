<?php

class Order
{
    private $id;
    private $email;
    private $items = [];
    private $subtotal = 0;
    private $discount = 0;
    private $tax = 0;
    private $total = 0;
    private $createdAt;

    public function __construct($id, $email)
    {
        $this->id = $id;
        $this->email = $email;
        $this->createdAt = date('c');
    }

    public function addItem($price, $qty = 1)
    {
        $qty = max(1, (int)$qty);
        $this->items[] = ['price' => $price, 'qty' => $qty];
        $this->subtotal += $price * $qty;
    }

    public function applyPromo($promo)
    {
        if (!$promo) return;

        if ($promo === 'VIP') {
            $this->discount = 200;
        }

        if ($promo === 'WELCOME') {
            $this->discount = $this->subtotal * 0.1;
        }
    }

    public function calculateTotals($taxRate)
    {
        $this->tax = ($this->subtotal - $this->discount) * $taxRate;
        $this->total = max(0, $this->subtotal - $this->discount + $this->tax);
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'items' => $this->items,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'total' => $this->total,
            'createdAt' => $this->createdAt,
        ];
    }

    public function getId()
    {
        return $this->id;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getTotal()
    {
        return $this->total;
    }
}