<?php

class Order
{
    private OrderId $id;
    private Email $email;
    private array $items;
    private string $status = 'pending';
    private Money $total;

    private function __construct(OrderId $id, Email $email, array $items)
    {
        $this->id = $id;
        $this->email = $email;
        $this->items = $items;
        $this->total = $this->calculateTotal();
    }

    public static function create(CreateOrderRequest $dto): Order
    {
        if (empty($dto->items)) {
            throw new Exception("Order must have items");
        }

        $email = new Email($dto->email);

        $items = [];
        foreach ($dto->items as $item) {
            $items[] = [
                'name' => $item['name'],
                'price' => new Money($item['price'], $item['currency']),
                'quantity' => $item['quantity']
            ];
        }

        $id = new OrderId(uniqid());

        return new Order($id, $email, $items);
    }

    private function calculateTotal(): Money
    {
        $sum = 0;
        $currency = $this->items[0]['price']->getCurrency();

        foreach ($this->items as $item) {
            $sum += $item['price']->getAmount() * $item['quantity'];
        }

        return new Money($sum, $currency);
    }

    public function markPaid(): void
    {
        if ($this->status !== 'pending') {
            throw new Exception("Cannot pay this order");
        }

        $this->status = 'paid';
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTotal(): Money
    {
        return $this->total;
    }
}