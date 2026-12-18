<?php

namespace App\MessageHandler\API\Author;

use App\Entity\Author;
use App\EntityManager\AuthorEntityManager;
use App\Message\API\DeleteAuthorMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class DeleteAuthorHandler
{
    use ValidatorTrait;
    private AuthorEntityManager $entityManager;

    public function __invoke(
        DeleteAuthorMessage $message,
    ): void {
        $this->validateDto(obj: $message->getDto(), groups:['delete']);

        $repo = $this->entityManager->entityManager->getRepository(Author::class);
        $entityToDelete = $repo->findOneById($message->getDto()->getId());

        $this->entityManager->delete($entityToDelete, true);
    }

    #[Required]
    public function setEntityManager(AuthorEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }
}
