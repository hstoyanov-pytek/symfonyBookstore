<?php

namespace App\MessageHandler\API\Author;

use App\Builder\AuthorBuilder;
use App\EntityManager\AuthorEntityManager;
use App\Message\API\UpdateAuthorMessage;
use App\Repository\AuthorRepository;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class UpdateAuthorHandler
{
    use ValidatorTrait;
    private AuthorEntityManager $entityManager;
    private readonly AuthorRepository $repo;
    private AuthorBuilder $builder;

    public function __invoke(
        UpdateAuthorMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['update']);

        $entity = $this->repo->findOneById($message->getDto()->getId());
        $entity = $this->builder->updateAuthor($entity, $message->getDto());

        $this->entityManager->update($entity);
    }

    #[Required]
    public function setEntityManager(AuthorEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setRepo(AuthorRepository $repo): self
    {
        $this->repo = $repo;

        return $this;
    }

    #[Required]
    public function setBuilder(AuthorBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
