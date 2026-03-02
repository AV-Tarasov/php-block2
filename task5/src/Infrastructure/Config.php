<?php

namespace Infrastructure;
class Config
{
    public $storagePath;
    public $tax;
    public $adminEmail;
    public $debug;

    public function __construct($storagePath, $tax, $adminEmail, $debug = true)
    {
        $this->storagePath = $storagePath;
        $this->tax = $tax;
        $this->adminEmail = $adminEmail;
        $this->debug = $debug;
    }
}