<?php

namespace App\EntityManager;

class LanguageEntityManager extends BaseEntityManager
{
    #[\Override]
    protected function postCreate(object $entity): void
    {
        // log that is recorded
    }

    #[\Override]
    protected function preCreate(object $entity): void
    {
        // log that its about to be recorded
    }
}
