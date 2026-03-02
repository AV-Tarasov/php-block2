<?php

class Order
{
    private string $id;
    private bool $paid = false;

    public function __construct(string $id)
    {
        $this->id = $id;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function pay(): void
    {
        if ($this->paid) {
            throw new Exception("Order already paid!");
        }
        $this->paid = true;
    }

    public function isPaid(): bool
    {
        return $this->paid;
    }

}