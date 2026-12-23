<?php

namespace App\Exception;

use Symfony\Component\HttpKernel\Exception\HttpException;

class ValidationNullObject extends HttpException
{
    public function __construct()
    {
        parent::__construct(
            statusCode: 422,
            message: sprintf('Trying to validate a null object'));
    }
}
