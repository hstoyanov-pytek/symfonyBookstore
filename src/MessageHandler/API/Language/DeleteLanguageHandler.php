<?php

namespace App\MessageHandler\API\Language;

use App\Entity\Language;
use App\EntityManager\LanguageEntityManager;
use App\Message\API\DeleteLanguageMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class DeleteLanguageHandler
{
    use ValidatorTrait;
    private LanguageEntityManager $entityManager;

    public function __invoke(
        DeleteLanguageMessage $message,
    ): void {
        $this->validateDto(obj: $message->getDto(), groups:['delete']);

        $repo = $this->entityManager->entityManager->getRepository(Language::class);
        $entityToDelete = $repo->findOneById($message->getDto()->getId());

        $this->entityManager->delete($entityToDelete, true);
    }

    #[Required]
    public function setEntityManager(LanguageEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }
}
