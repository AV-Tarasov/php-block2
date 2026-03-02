<?php

namespace src\Notification;
interface NotifierInterface
{
    public function notify(array $order): void;
}