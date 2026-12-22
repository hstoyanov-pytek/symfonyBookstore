<?php

namespace App\Exception;

use Symfony\Component\HttpKernel\Exception\HttpException;

class ValidationError extends HttpException
{
    public function __construct(object $obj, string $errors)
    {
        parent::__construct(
            statusCode: 400,
            message: sprintf('Validating object %s failed. Errors: %s', $obj::class, $errors));
    }
}
