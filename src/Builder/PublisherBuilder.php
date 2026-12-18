<?php

namespace App\Builder;

use App\Dto\API\PublisherDto;
use App\Entity\Publisher;

class PublisherBuilder
{
    public function build(PublisherDto $dto): Publisher
    {
        return new Publisher()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updatePublisher(Publisher $publisher, PublisherDto $dto) : Publisher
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
