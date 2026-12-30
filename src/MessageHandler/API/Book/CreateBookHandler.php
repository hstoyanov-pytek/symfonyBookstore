<?php

namespace App\MessageHandler\API\Book;

use App\Builder\BookBuilder;
use App\EntityManager\BookEntityManager;
use App\Message\API\CreateBookMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class CreateBookHandler
{
    use ValidatorTrait;
    private BookEntityManager $entityManager;
    private BookBuilder $builder;

    public function __invoke(
        CreateBookMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['create']);
        $entity = $this->builder->build($message->getDto());

        $this->entityManager->create($entity);
    }

    #[Required]
    public function setEntityManager(BookEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setBuilder(BookBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
