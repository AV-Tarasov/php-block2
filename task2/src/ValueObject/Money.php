<?php

class Money{
    private int $amount;
    private string $currency;

    public function __construct(int $amount, string $currency){
        if($amount < 0){
            throw new Exception('Money amount must be greater than 0');
        }
        $this->amount = $amount;
        $this->currency = $currency;
    }

    public function getAmount(): int {
        return $this->amount;
    }
    public function getCurrency(): string {
        return $this->currency;
    }
}