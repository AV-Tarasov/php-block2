<?php

namespace Infrastructure;
class JsonStorage
{
    private $path;

    public function __construct($path)
    {
        $this->path = $path;
    }

    public function load()
    {
        if (!file_exists($this->path)) {
            return ['users' => [], 'orders' => []];
        }

        $raw = file_get_contents($this->path);
        return json_decode($raw, true);
    }

    public function save($data)
    {
        file_put_contents(
            $this->path,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}