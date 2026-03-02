<?php

class InMemoryOrderRepository implements OrderRepositoryInterface
{
    private array $storage = [];

    public function save(Order $order): void
    {
        $this->storage[$order->getId()] = $order;
    }

    public function findById(string $id): ?Order
    {
        return $this->storage[$id] ?? null;
    }
}