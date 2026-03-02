<?php

namespace src\Repository;

class OrderRepository
{
    private string $storageFile;

    public function __construct(string $storageFile)
    {
        $this->storageFile = $storageFile;
    }

    public function save(array $order): void
    {
        $existing = [];

        if (file_exists($this->storageFile)) {
            $raw = file_get_contents($this->storageFile);
            $existing = json_decode((string)$raw, true) ?? [];
        }

        $existing[] = $order;

        file_put_contents(
            $this->storageFile,
            json_encode($existing, JSON_UNESCAPED_UNICODE)
        );
    }
}