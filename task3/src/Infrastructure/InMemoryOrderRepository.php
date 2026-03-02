<?php

class InMemoryOrderRepository implements OrderRepositoryInterface
{
    public function getAll(): array
    {
        return [
            ['id' => 1, 'total' => 100],
            ['id' => 2, 'total' => 200],
        ];
    }
}