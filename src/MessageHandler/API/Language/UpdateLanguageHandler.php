<?php

namespace App\MessageHandler\API\Language;

use App\Builder\LanguageBuilder;
use App\EntityManager\LanguageEntityManager;
use App\Message\API\UpdateLanguageMessage;
use App\Repository\LanguageRepository;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class UpdateLanguageHandler
{
    use ValidatorTrait;
    private LanguageEntityManager $entityManager;
    private readonly LanguageRepository $repo;
    private LanguageBuilder $builder;

    public function __invoke(
        UpdateLanguageMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['update']);

        $entity = $this->repo->findOneById($message->getDto()->getId());
        $entity = $this->builder->updateLanguage($entity, $message->getDto());

        $this->entityManager->update($entity);
    }

    #[Required]
    public function setEntityManager(LanguageEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setRepo(LanguageRepository $repo): self
    {
        $this->repo = $repo;

        return $this;
    }

    #[Required]
    public function setBuilder(LanguageBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
