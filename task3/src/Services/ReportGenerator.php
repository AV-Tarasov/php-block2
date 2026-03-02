<?php

class ReportGenerator
{
    public function __construct(
        private OrderRepositoryInterface $orders,
        private ClockInterface           $clock,
        private LoggerInterface          $logger
    )
    {
    }

    public function generate(): string
    {
        $orders = $this->orders->getAll();

        $total = array_sum(array_column($orders, 'total'));
        $count = count($orders);
        $time = $this->clock->now()->format('Y-m-d H:i:s');

        $this->logger->log('Report generated');

        return "Report at $time: $count orders, total = $total";
    }
}