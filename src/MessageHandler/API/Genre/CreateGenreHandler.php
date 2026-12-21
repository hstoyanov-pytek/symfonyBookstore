<?php

namespace App\MessageHandler\API\Genre;

use App\Builder\GenreBuilder;
use App\EntityManager\GenreEntityManager;
use App\Message\API\CreateGenreMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class CreateGenreHandler
{
    use ValidatorTrait;
    private GenreEntityManager $entityManager;
    private GenreBuilder $builder;

    public function __invoke(
        CreateGenreMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['create']);
        $entity = $this->builder->build($message->getDto());

        $this->entityManager->create($entity);
    }

    #[Required]
    public function setEntityManager(GenreEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setBuilder(GenreBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
