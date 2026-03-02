<?php

class CreateOrder
{
    private OrderRepositoryInterface $repository;

    public function __construct(OrderRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function execute(CreateOrderRequest $request): void
    {
        $order = new Order($request->id);

        $this->repository->save($order);
    }

}