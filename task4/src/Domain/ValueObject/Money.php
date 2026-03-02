<?php

class Money
{
    private int $amount;

    public function __construct(int $amount)
    {
        if ($amount < 0) {
            throw new Exception("Money needs to be a positive integer");
        }
        $this->amount = $amount;
    }

    public function getAmount(): int
    {
        return $this->amount;
    }
}
