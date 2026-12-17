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
        $validatedEntity = $this->validateDto($message->getDto(), ['create']);

        $createdEntity = $this->entityManager->create($validatedEntity);

        return $createdEntity;
    }

    #[Required]
    public function setEntityManager(BaseEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }
}
