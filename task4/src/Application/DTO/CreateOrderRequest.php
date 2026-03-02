<?php

class CreateOrderRequest{
    public string $id;

    public function __construct(string $id)
    {
         $this->id = $id;
    }
}