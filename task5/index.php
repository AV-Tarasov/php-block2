<?php

use Infrastructure\Config;
use Infrastructure\JsonStorage;
use Infrastructure\Notifier;

require_once 'src/Domain/Order.php';
require_once 'src/Application/OrderCalculator.php';
require_once 'src/Application/OrderService.php';
require_once 'src/Infrastructure/JsonStorage.php';
require_once 'src/Infrastructure/Notifier.php';
require_once 'src/Infrastructure/Config.php';

$config = new Config(
    __DIR__ . '/var/data.json',
    0.05,
    'admin@example.com',
    true
);

$service = new OrderService(
    new JsonStorage($config->storagePath),
    new OrderCalculator(),
    new Notifier($config->adminEmail, $config->debug),
    $config
);

$result = $service->process([
    'email' => 'user@example.com',
    'items' => [
        ['price' => 100, 'qty' => 2],
        ['price' => 50, 'qty' => 1],
    ],
    'promo' => 'WELCOME',
]);

print_r($result);