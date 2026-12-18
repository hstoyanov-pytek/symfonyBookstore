<?php

namespace App\Builder;

use App\Dto\API\LanguageDto;
use App\Entity\Language;

class LanguageBuilder
{
    public function build(LanguageDto $dto): Language
    {
        return new Language()
            ->setDeleted($dto->getDeleted())
            ->setName($dto->getName());
    }

    public function updateLanguage(Language $entity, LanguageDto $dto) : Language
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
