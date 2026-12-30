<?php

namespace App\EntityManager;

use App\Enum\BookStatus;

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

    #[\Override]
    public function delete(object $entity, bool $soft = false): void
    {
        $this->preDelete($entity);
        if (!$soft) {

            $this->entityManager->remove($entity);
            $this->entityManager->flush();

            $this->postDelete($entity);
            return;
        }

        $entity->setStatus(BookStatus::Deleted->value);
        $this->entityManager->flush();

        $this->postDelete($entity);
    }

    public function disable(object $entity): void
    {
        $this->preDisable($entity);

        $entity->setStatus(BookStatus::Unavailable->value);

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
