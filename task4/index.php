<?php

require_once 'src/Domain/Entity/Order.php';
require_once 'src/Domain/ValueObject/Money.php';
require_once 'src/Domain/Repository/OrderRepositoryInterface.php';

require_once 'src/Application/DTO/CreateOrderRequest.php';
require_once 'src/Application/UseCase/CreateOrder.php';

require_once 'src/Infrastructure/Persistence/InMemoryOrderRepository.php';

$repository = new InMemoryOrderRepository();

$createOrder = new CreateOrder($repository);

$request = new CreateOrderRequest("order-1");

$createOrder->execute($request);

echo "Order created!";