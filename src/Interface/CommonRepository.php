<?php

namespace App\Interface;

use App\Dto\FiltersDTO;
use Pagerfanta\Pagerfanta;

interface CommonRepository
{
    public function fetchAll(): Pagerfanta;

    public function fetchAvailable(): array;

    public function fetchAvailablePaginated(): Pagerfanta;

    /// For the forms
    public function fetchAllFiltered(FiltersDTO $dto): array;
}
