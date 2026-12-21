<?php

namespace App\EntityManager;

use App\Traits\SerializerTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use RuntimeException;

class BaseEntityManager
{
    use SerializerTrait;
    public function __construct(
        public readonly EntityManagerInterface      $entityManager,
        public readonly ?ServiceEntityRepository    $repository = null,
        private readonly ?string                    $entity = null,
    )
    {}

    public function create(object $data): object
    {
        $this->preCreate($data);

        $this->entityManager->persist($data);
        $this->entityManager->flush();

        $this->postCreate($data);

        return $data;
    }

    public function update(object $data): void
    {
        $this->preUpdate($data);

        $this->entityManager->flush();

        $this->postUpdate($data);
    }

    public function delete(object $entity, bool $soft = false): void
    {
        $this->preDelete($entity);

        if (!$soft) {

            $this->entityManager->remove($entity);
            $this->entityManager->flush();

            $this->postDelete($entity);
            return;
        }

        if (!property_exists($entity, 'deleted')) {
            throw new RuntimeException('Not soft deletable entity !');
        }

        $entity->setDeleted(true);

        $this->entityManager->flush();

        $this->postDelete($entity);
    }

    protected function preCreate(object $entity): void
    {

    }

    protected function postCreate(object $entity): void
    {

    }

    protected function preUpdate(object $entity): void
    {

    }

    protected function postUpdate(object $entity): void
    {

    }

    protected function preDelete(object $entity): void
    {

    }

    protected function postDelete(object $entity): void
    {

    }

}
