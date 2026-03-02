<?php

namespace src\Notification;

class CustomerNotifier implements NotifierInterface
{
    private bool $debug;

    public function __construct(bool $debug = true)
    {
        $this->debug = $debug;
    }

    public function notify(array $order): void
    {
        $email = $order['customer']['email'] ?? null;

        if (!$email) {
            return;
        }

        $msg = "Thanks! Your order {$order['id']} total={$order['pricing']['total']}";

        if ($this->debug) {
            error_log("[MAIL to {$order['customer']['email']}] {$msg}");
        }
    }
}