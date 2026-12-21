<?php

namespace App\Exception;

use App\StatusCode\NotFound;
use Exception;

#[NotFound]
class EntityNotFound extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: sprintf('Entity can not be found!'));
    }
}
