<?php

namespace App\MessageHandler\API\Genre;

use App\Builder\GenreBuilder;
use App\EntityManager\GenreEntityManager;
use App\Message\API\UpdateGenreMessage;
use App\Repository\GenreRepository;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class UpdateGenreHandler
{
    use ValidatorTrait;
    private GenreEntityManager $entityManager;
    private readonly GenreRepository $repo;
    private GenreBuilder $builder;

    public function __invoke(
        UpdateGenreMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['update']);

        $entity = $this->repo->findOneById($message->getDto()->getId());
        $entity = $this->builder->updateGenre($entity, $message->getDto());

        $this->entityManager->update($entity);
    }

    #[Required]
    public function setEntityManager(GenreEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setRepo(GenreRepository $repo): self
    {
        $this->repo = $repo;

        return $this;
    }

    #[Required]
    public function setBuilder(GenreBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
