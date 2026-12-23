<?php

namespace App\Builder;

use App\Dto\API\EntityDto;
use App\Entity\Author;

class AuthorBuilder
{
    public function build(EntityDto $dto): Author
    {
        return new Author()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updateAuthor(Author $entity, EntityDto $dto) : Author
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
