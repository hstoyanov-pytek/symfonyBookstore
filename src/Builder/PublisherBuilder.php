<?php

namespace App\Builder;

use App\Dto\API\EntityDto;
use App\Entity\Publisher;

class PublisherBuilder
{
    public function build(EntityDto $dto): Publisher
    {
        return new Publisher()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updatePublisher(Publisher $publisher, EntityDto $dto) : Publisher
    {
        if($dto->getDeleted())
        {
            $publisher->setDeleted($dto->getDeleted());
        }

        if($dto->getName())
        {
            $publisher->setName($dto->getName());
        }

        return $publisher;
    }
}
