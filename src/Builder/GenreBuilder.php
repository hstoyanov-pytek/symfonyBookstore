<?php

namespace App\Builder;

use App\Dto\API\GenreDto;
use App\Entity\Genre;

class GenreBuilder
{
    public function build(GenreDto $dto): Genre
    {
        return new Genre()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updateGenre(Genre $entity, GenreDto $dto) : Genre
    {
        if($dto->getDeleted())
        {
            $entity->setDeleted($dto->getDeleted());
        }

        if($dto->getName())
        {
            $entity->setName($dto->getName());
        }

        return $entity;
    }
}
