<?php

namespace App\Builder;

use App\Dto\API\EntityDto;
use App\Entity\Genre;

class GenreBuilder
{
    public function build(EntityDto $dto): Genre
    {
        return new Genre()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updateGenre(Genre $entity, EntityDto $dto) : Genre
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
