<?php

namespace App\MessageHandler;

use App\Message\CreateEntity;
use App\EntityManager\BaseEntityManager;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class CreateEntityHandler
{
    use ValidatorTrait;
    private BaseEntityManager $entityManager;

    public function __construct()
    {
    }

    public function __invoke(
        CreateEntity $message,
    ): mixed {
        $this->validateDto($message->getDto(), ['create']);

        $entityBuilderClass =  "\\App\\Builder\\". $message->getDto()->getEntityClass() . "Builder";
        $entityBuilder = new ($entityBuilderClass)($message->getDto());
        $entity = $entityBuilder->build();

        $createdEntity = $this->entityManager->create($entity);

        return $createdEntity;
    }

    #[Required]
    public function setEntityManager(BaseEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }
}
