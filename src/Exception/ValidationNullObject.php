<?php

namespace App\Exception;

use Exception;

class ValidationNullObject extends Exception
{
    public function __construct()
    {
        parent::__construct(
            message: sprintf('Trying to validate a null object'));
    }
}
