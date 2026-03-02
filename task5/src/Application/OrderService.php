<?php

class OrderService
{
    private $storage;
    private $calculator;
    private $notifier;
    private $config;

    public function __construct($storage, $calculator, $notifier, $config)
    {
        $this->storage = $storage;
        $this->calculator = $calculator;
        $this->notifier = $notifier;
        $this->config = $config;
    }

    public function process($input)
    {
        if (empty($input['email'])) {
            return ['ok' => false, 'error' => 'email required'];
        }

        $email = trim($input['email']);
        if (strpos($email, '@') === false) {
            return ['ok' => false, 'error' => 'invalid email'];
        }

        $data = $this->storage->load();
        $users = isset($data['users']) ? $data['users'] : [];
        $orders = isset($data['orders']) ? $data['orders'] : [];

        if (!isset($users[$email])) {
            $users[$email] = [
                'email' => $email,
                'createdAt' => date('c'),
                'orders' => 0,
            ];
        }

        $order = new Order(uniqid('ord_', true), $email);

        $this->calculator->calculate(
            $order,
            isset($input['items']) ? $input['items'] : [],
            isset($input['promo']) ? $input['promo'] : null,
            $this->config->tax
        );

        $orders[] = $order->toArray();
        $users[$email]['orders']++;

        $this->storage->save([
            'users' => $users,
            'orders' => $orders,
        ]);

        $this->notifier->notifyAdmin($order);
        $this->notifier->notifyUser($order);

        return ['ok' => true, 'order' => $order->toArray()];
    }
}