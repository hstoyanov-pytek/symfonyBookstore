<?php

namespace App\Exception;

use App\StatusCode\NotFound;
use Exception;

#[NotFound]
class EntityNotFound extends Exception
{
    public function __construct(string $entityClass)
    {
        parent::__construct(
            message: sprintf('Entity: %s can not be found!', $entityClass));
    }
}
