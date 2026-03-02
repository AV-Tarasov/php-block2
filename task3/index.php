<?php

require 'src/Contracts/ClockInterface.php';
require 'src/Contracts/LoggerInterface.php';
require 'src/Contracts/OrderRepositoryInterface.php';

require 'src/Infrastructure/SystemClock.php';
require 'src/Infrastructure/EchoLogger.php';
require 'src/Infrastructure/InMemoryOrderRepository.php';

require 'src/Services/ReportGenerator.php';
require 'src/Container/Container.php';

$container = new Container();

$container->singleton(OrderRepositoryInterface::class, fn() => new InMemoryOrderRepository());
$container->singleton(ClockInterface::class, fn() => new SystemClock());
$container->singleton(LoggerInterface::class, fn() => new EchoLogger());

$container->set(ReportGenerator::class, fn($c) => new ReportGenerator(
    $c->get(OrderRepositoryInterface::class),
    $c->get(ClockInterface::class),
    $c->get(LoggerInterface::class),
));

echo $container->get(ReportGenerator::class)->generate();