<?php

namespace App\Interface;

use Pagerfanta\Pagerfanta;

interface CommonRepository
{
    public function fetchAll(): Pagerfanta;

    public function fetchAvailable(): array;

    public function fetchAvailablePaginated(): Pagerfanta;
}
