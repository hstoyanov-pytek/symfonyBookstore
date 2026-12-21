<?php

namespace App\MessageHandler\API\Author;

use App\Builder\AuthorBuilder;
use App\EntityManager\AuthorEntityManager;
use App\Message\API\CreateAuthorMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class CreateAuthorHandler
{
    use ValidatorTrait;
    private AuthorEntityManager $entityManager;
    private AuthorBuilder $builder;

    public function __invoke(
        CreateAuthorMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['create']);
        $entity = $this->builder->build($message->getDto());

        $this->entityManager->create($entity);
    }

    #[Required]
    public function setEntityManager(AuthorEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setBuilder(AuthorBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
