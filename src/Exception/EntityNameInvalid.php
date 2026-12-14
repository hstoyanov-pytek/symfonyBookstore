<?php

namespace App\Exception;

use Exception;
use App\StatusCode\Invalid;

#[Invalid]
class EntityNameInvalid extends Exception
{
    public function __construct(string $name)
    {
        parent::__construct(
            sprintf('%s is invalid, please input a valid name!', $name)
        );
    }
}
