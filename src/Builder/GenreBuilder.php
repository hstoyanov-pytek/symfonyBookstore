<?php

namespace App\Builder;

use App\Dto\API\GenreDto;
use App\Entity\Genres;

class GenreBuilder
{
    public function build(GenreDto $dto): Genres
    {
        return new Genres()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updatePublisher(Genres $entity, GenreDto $dto) : Genres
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
