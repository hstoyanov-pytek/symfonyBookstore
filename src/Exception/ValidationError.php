<?php

namespace App\Exception;

use Exception;

class ValidationError extends Exception
{
    public function __construct(object $obj, string $errors)
    {
        parent::__construct(
            message: sprintf('Validating object %s failed. Errors: %s', $obj::class, $errors));
    }
}
