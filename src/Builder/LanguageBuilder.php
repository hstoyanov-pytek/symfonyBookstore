<?php

namespace App\Builder;

use App\Dto\API\EntityDto;
use App\Entity\Language;

class LanguageBuilder
{
    public function build(EntityDto $dto): Language
    {
        return new Language()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updateLanguage(Language $entity, EntityDto $dto) : Language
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
