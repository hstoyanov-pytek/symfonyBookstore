<?php

namespace App\StatusCode;

use App\Interface\StatusCodeProvider;
use Attribute;
use Symfony\Component\HttpFoundation\Response;

#[Attribute(Attribute::TARGET_CLASS)]
class Invalid implements StatusCodeProvider
{
    public function getStatusCode(): int
    {
        return Response::HTTP_NOT_ACCEPTABLE;
    }
}
