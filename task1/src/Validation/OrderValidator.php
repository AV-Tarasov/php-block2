<?php

namespace src\Validation;

use Exception;

class OrderValidator
{
    public function validate(array $input): void
    {
        if (!isset($input['customer']['email'])) {
            throw new Exception('customer email required');
        }

        $email = trim((string)$input['customer']['email']);

        if ($email === '' || strpos($email, '@') === false) {
            throw new Exception('invalid email');
        }

        if (empty($input['items']) || !is_array($input['items'])) {
            throw new Exception('items required');
        }

    }
}