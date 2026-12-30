<?php

namespace App\MessageHandler\API\Book;

use App\Builder\BookBuilder;
use App\Entity\Book;
use App\EntityManager\BookEntityManager;
use App\Message\API\UpdateBookMessage;
use App\Repository\BookRepository;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class UpdateBookHandler
{
    use ValidatorTrait;
    private BookEntityManager $entityManager;
    private readonly BookRepository $repo;
    private BookBuilder $builder;

    public function __invoke(
        UpdateBookMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['update']);

        $entity = $this->repo->findOneById($message->getDto()->getId());
        $entity = $this->builder->updateBook($entity, $message->getDto());

        $this->entityManager->update($entity);
    }

    #[Required]
    public function setEntityManager(BookEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setRepo(BookRepository $repo): self
    {
        $this->repo = $repo;

        return $this;
    }

    #[Required]
    public function setBuilder(BookBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
