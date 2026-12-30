<?php

namespace App\EntityManager;

class BookEntityManager extends BaseEntityManager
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

    public function disable(object $entity): void
    {
        $this->preDisable($entity);

        $entity->setAvailable(false);

        $this->entityManager->flush();

        $this->postDisable($entity);
    }

    protected function preDisable(object $entity): void
    {

    }

    protected function postDisable(object $entity): void
    {

    }
}
