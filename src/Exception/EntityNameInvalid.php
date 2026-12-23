<?php

namespace App\Exception;

use App\StatusCode\Invalid;
use Symfony\Component\HttpKernel\Exception\HttpException;

#[Invalid]
class EntityNameInvalid extends HttpException
{
    public function __construct(string $name)
    {
        parent::__construct(
            statusCode: 422,
            message: sprintf('%s is invalid, please input a valid name!', $name)
        );
    }
}
