<?php

namespace App\Builder;

use App\Dto\API\LanguageDto;
use App\Entity\Languages;

class LanguageBuilder
{
    public function build(LanguageDto $dto): Languages
    {
        return new Languages()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updatePublisher(Languages $entity, LanguageDto $dto) : Languages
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
