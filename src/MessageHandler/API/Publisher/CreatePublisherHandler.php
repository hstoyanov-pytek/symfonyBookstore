<?php

namespace App\MessageHandler\API\Publisher;

use App\Builder\PublisherBuilder;
use App\EntityManager\PublisherEntityManager;
use App\Message\API\CreatePublisherMessage;
use App\Traits\ValidatorTrait;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Contracts\Service\Attribute\Required;

#[AsMessageHandler]
class CreatePublisherHandler
{
    use ValidatorTrait;
    private PublisherEntityManager $entityManager;
    private PublisherBuilder $builder;

    public function __invoke(
        CreatePublisherMessage $message,
    ): void {
        $this->validateDto($message->getDto(), ['create']);
        $entity = $this->builder->build($message->getDto());

        $this->entityManager->create($entity);
    }

    #[Required]
    public function setEntityManager(PublisherEntityManager $entityManager): self
    {
        $this->entityManager = $entityManager;

        return $this;
    }

    #[Required]
    public function setBuilder(PublisherBuilder $builder): self
    {
        $this->builder = $builder;

        return $this;
    }
}
