<?php

namespace src\Notification;

class AdminNotifier implements NotifierInterface
{
    private string $email;
    private bool $debug;

    public function __construct(string $email, bool $debug)
    {
        $this->email = $email;
        $this->debug = $debug;
    }

    public function notify(array $order): void
    {
        if (!$this->debug) {
            return;
        }

        $msg = "New order {$order['id']} total={$order['pricing']['total']} customer={$order['customer']['email']}";

        error_log("[MAIL to {$this->email}] {$msg}");
    }
}
