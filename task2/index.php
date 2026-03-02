<?php

require 'src/DTO/CreateOrderRequest.php';
require 'src/ValueObject/Email.php';
require 'src/ValueObject/Money.php';
require 'src/ValueObject/OrderId.php';
require 'src/Entity/Order.php';

$dto = new CreateOrderRequest('test@mail.com', [
    ['name' => 'Phone', 'price' => 1000, 'currency' => 'RUB', 'quantity' => 1]
]);

$order = Order::create($dto);
echo $order->getStatus(); // pending

$order->markPaid();
echo $order->getStatus(); // paid

$total = $order->getTotal();
echo $total->getAmount();