<?php

class Container
{
    private array $definitions = [];
    private array $instances = [];

    public function set(string $id, callable $factory): void
    {
        $this->definitions[$id] = $factory;
    }

    public function singleton(string $id, callable $factory): void
    {
        $this->definitions[$id] = function ($c) use ($id, $factory) {
            if (!isset($this->instances[$id])) {
                $this->instances[$id] = $factory($c);
            }
            return $this->instances[$id];
        };
    }

    public function get(string $id)
    {
        return $this->definitions[$id]($this);
    }
}