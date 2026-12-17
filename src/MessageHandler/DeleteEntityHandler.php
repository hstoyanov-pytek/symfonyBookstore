<?php

namespace App\MessageHandler;

use App\Message\DeleteEntity;
use App\EntityManager\BaseEntityManager;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class DeleteEntityHandler
{
    use ValidatorTrait;
    private BaseEntityManager $entityManager;

    public function __construct()
    {
    }

    public function __invoke(
        DeleteEntity $message,
    ): mixed {
        $this->validateDto($message->getDto(), ['delete']);

        $class = "\\App\\Entity\\" . $message->getDto()->getEntityClass();

        $repo = $this->entityManager->entityManager->getRepository($class);
        $entityToDelete = $repo->findOneById($message->getDto()->getId());

        $this->entityManager->delete($entityToDelete, true);

        return "Success";
    }

    #[Required]
    public function setEntityManager(BaseEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }
}
