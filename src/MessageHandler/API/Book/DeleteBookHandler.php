<?php

namespace App\MessageHandler\API\Book;

use App\Entity\Book;
use App\EntityManager\BookEntityManager;
use App\Message\API\DeleteBookMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class DeleteBookHandler
{
    use ValidatorTrait;
    private BookEntityManager $entityManager;

    public function __invoke(
        DeleteBookMessage $message,
    ): void {
        $this->validateDto(obj: $message->getDto(), groups:['delete']);

        $repo = $this->entityManager->entityManager->getRepository(Book::class);
        $entityToDelete = $repo->findOneById($message->getDto()->getId());

        $this->entityManager->delete($entityToDelete, true);
    }

    #[Required]
    public function setEntityManager(BookEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }
}
