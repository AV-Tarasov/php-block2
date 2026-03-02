<?php

class CreateOrderRequest
{
    public string $email;
    public array $items;

    public function __construct(string $email, array $items)
    {
        $this->email = $email;
        $this->items = $items;
    }
}