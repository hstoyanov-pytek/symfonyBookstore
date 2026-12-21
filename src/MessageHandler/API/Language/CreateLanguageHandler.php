<?php

namespace App\MessageHandler\API\Language;

use App\Builder\LanguageBuilder;
use App\EntityManager\LanguageEntityManager;
use App\Message\API\CreateLanguageMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class CreateLanguageHandler
{
    use ValidatorTrait;
    private LanguageEntityManager $entityManager;
    private LanguageBuilder $builder;

    public function __invoke(
        CreateLanguageMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['create']);
        $entity = $this->builder->build($message->getDto());

        $this->entityManager->create($entity);
    }

    #[Required]
    public function setEntityManager(LanguageEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setBuilder(LanguageBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
