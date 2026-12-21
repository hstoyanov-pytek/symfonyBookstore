<?php

namespace App\MessageHandler\API\Genre;

use App\Entity\Genre;
use App\EntityManager\GenreEntityManager;
use App\Message\API\DeleteGenreMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class DeleteGenreHandler
{
    use ValidatorTrait;
    private GenreEntityManager $entityManager;

    public function __invoke(
        DeleteGenreMessage $message,
    ): void {
        $this->validateDto(obj: $message->getDto(), groups:['delete']);

        $repo = $this->entityManager->entityManager->getRepository(Genre::class);
        $entityToDelete = $repo->findOneById($message->getDto()->getId());

        $this->entityManager->delete($entityToDelete, true);
    }

    #[Required]
    public function setEntityManager(GenreEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }
}
