<?php

namespace App\Interface;

use App\Dto\FiltersDTO;
use Pagerfanta\Pagerfanta;

interface CommonRepository
{
    public function fetchAll(bool $fetchAvailable = false): Pagerfanta;

    public function fetchAvailable(): array;

    /// For the forms
    public function fetchAllFiltered(FiltersDTO $dto): array;

    // For entities
    public function fetchEntitiesByFilter(array $dtos): ?Pagerfanta;

    public function getEmptyArray(): Pagerfanta;
}
