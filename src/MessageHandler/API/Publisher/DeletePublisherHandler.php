<?php

namespace App\MessageHandler\API\Publisher;

use App\Entity\Publisher;
use App\EntityManager\PublisherEntityManager;
use App\Message\API\DeletePublisherMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class DeletePublisherHandler
{
    use ValidatorTrait;
    private PublisherEntityManager $entityManager;

    public function __invoke(
        DeletePublisherMessage $message,
    ): void {
        $this->validateDto(obj: $message->getDto(), groups:['delete']);

        $repo = $this->entityManager->entityManager->getRepository(Publisher::class);
        $entityToDelete = $repo->findOneById($message->getDto()->getId());

        $this->entityManager->delete($entityToDelete, true);
    }

    #[Required]
    public function setEntityManager(PublisherEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }
}
