<?php

namespace App\Exception;

use App\StatusCode\NotFound;
use Symfony\Component\HttpKernel\Exception\HttpException;

#[NotFound]
class EntityNotFound extends HttpException
{
    public function __construct()
    {
        parent::__construct(
            statusCode: 404,
            message: sprintf('Entity can not be found!'));
    }
}
