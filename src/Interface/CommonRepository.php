<?php

namespace App\Interface;

use Pagerfanta\Pagerfanta;

interface CommonRepository
{
    public function fetchAll(): Pagerfanta;
}
