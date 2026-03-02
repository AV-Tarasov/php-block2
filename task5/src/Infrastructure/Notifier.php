<?php

namespace Infrastructure;
use Order;

class Notifier
{
    private $adminEmail;
    private $debug;

    public function __construct($adminEmail, $debug = true)
    {
        $this->adminEmail = $adminEmail;
        $this->debug = $debug;
    }

    public function notifyAdmin(Order $order)
    {
        if (!$this->debug) return;

        error_log("[ADMIN {$this->adminEmail}] Order {$order->getId()} total={$order->getTotal()}");
    }

    public function notifyUser(Order $order)
    {
        if (!$this->debug) return;

        error_log("[USER {$order->getEmail()}] Order {$order->getId()} created, total={$order->getTotal()}");
    }
}