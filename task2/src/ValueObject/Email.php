<?php

class Email
{
    private string $email;

    public function __construct(string $value){
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email address");
        }
        $this->email = $value;
    }

    public function getEmail():string{
        return $this->email;
    }
}
