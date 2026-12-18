<?php

namespace App\MessageHandler\API\Publisher;

use App\Builder\PublisherBuilder;
use App\EntityManager\PublisherEntityManager;
use App\Message\API\UpdatePublisherMessage;
use App\Repository\PublisherRepository;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class UpdatePublisherHandler
{
    use ValidatorTrait;
    private PublisherEntityManager $entityManager;
    private readonly PublisherRepository $repo;
    private PublisherBuilder $builder;

    public function __invoke(
        UpdatePublisherMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['update']);

        $entity = $this->repo->findOneById($message->getDto()->getId());
        $entity = $this->builder->updatePublisher($entity, $message->getDto());

        $this->entityManager->update($entity);
    }

    #[Required]
    public function setEntityManager(PublisherEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setRepo(PublisherRepository $repo): self
    {
        $this->repo = $repo;

        return $this;
    }

    #[Required]
    public function setBuilder(PublisherBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
