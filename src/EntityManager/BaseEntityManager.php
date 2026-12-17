<?php

namespace App\EntityManager;

use App\Traits\SerializerTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
// use Symfony\Component\Validator\Exception\RuntimeException;

class BaseEntityManager
{
    use SerializerTrait;
    public function __construct(
        public readonly EntityManagerInterface      $entityManager,
        public readonly ?ServiceEntityRepository    $repository = null,
        private readonly ?string                    $entity = null,
    )
    {}

    public function create(object|string $data): object
    {
        $data = match (true) {
            is_string($data) => $this->deserialize($data, $this->entity),
            is_object($data) => $data,
        };

        $this->preCreate($data);

        $this->entityManager->persist($data);
        $this->entityManager->flush();

        $this->postCreate($data);

        return $data;
    }
//
//     public function update(object|string $entity, object|array|string $data): void
//     {
//         //TODO deep deserialize
//         $data = match (true) {
//             is_string($data) => $this->deserialize($data, $this->entity),
//             default => $entity
//         };
//
//         $this->preUpdate($data);
//
//         $this->entityManager->flush();
//
//         $this->postUpdate($data);
//     }

//     public function delete(object|string $entity, bool $soft = false): void
//     {
//         //TODO deep deserialize
//         $entity = match (true) {
//             is_string($entity) => 'todo:find entity',
//             default => $entity
//         };
//
//         $this->preDelete($entity);
//
//         if (!$soft) {
//
//             $this->entityManager->remove($entity);
//             $this->entityManager->flush();
//
//             $this->postDelete($entity);
//             return;
//         }
//
//         if (!property_exists($entity, 'isDeleted')) {
//             throw new RuntimeException('Not soft deletable entity !');
//         }
//
//         $entity->setIsDeleted(true);
//
//         $this->entityManager->flush();
//
//         $this->postDelete($entity);
//     }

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
