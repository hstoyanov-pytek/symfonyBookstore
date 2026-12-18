<?php

namespace App\Builder;

use App\Dto\API\AuthorDto;
use App\Entity\Author;

class AuthorBuilder
{
    public function build(AuthorDto $dto): Author
    {
        return new Author()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updatePublisher(Author $entity, AuthorDto $dto) : Author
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
