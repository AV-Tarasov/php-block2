<?php

class OrderId
{
    private string $value;

    public function __construct(string $value)
    {
        if ($value === '') {
            throw new Exception('OrderId value cannot be empty');
        }
        $this->value = $value;
    }

    public function fetValue(): string
    {
        return $this->value;
    }
}