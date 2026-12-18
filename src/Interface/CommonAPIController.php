<?php

namespace App\Interface;

interface CommonAPIController
{
    public function createResponse(string $responseString): array;
}
