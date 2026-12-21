<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\PublisherBuilder;
use App\Dto\API\PublisherDto;
use App\Dto\FiltersDTO;
use App\Entity\Publisher;
use App\EntityManager\PublisherEntityManager;
use App\Interface\CommonAPIController;
use App\Message\API\CreatePublisherMessage;
use App\Message\API\UpdatePublisherMessage;
use App\Message\API\DeletePublisherMessage;
use App\Repository\PublisherRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/v1/publisher', name:'api_publisher', firewall: 'api_firewall')]
class PublisherController extends AbstractController implements CommonAPIController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private readonly PublisherRepository $repository,
        private PublisherEntityManager $entityManager,
        private PublisherBuilder $builder,
    ) {
    }

    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        $dto = $this->deserialize($request->getContent(), PublisherDto::class);
        $this->validateDto($dto, ['create']);

        $publisher = $this->builder->build($dto);

        $this->entityManager->create($publisher);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s was created", $publisher())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/get', methods: ['GET'])] // TODO add filters and pagination
    public function getAll(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        $filters = $request->query->all()['filters'];
        $filtersDTO = new FiltersDTO()->fromArray($filters);

        $publishers = $this->repository->fetchByFilter($filtersDTO, $request->query->get('available', true));
        $publishers->setCurrentPage($request->query->get('page', 1));
        $publishers->setMaxPerPage(20);

        $jsonContent = $this->serialize($publishers, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Publisher $publisher,
    ): JsonResponse {
            $jsonContent = $this->serialize($publisher, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Publisher $publisher,
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);
        $publisherName = $publisher->getName();

        $dto = $this->deserialize($request->getContent(), PublisherDto::class);

        $this->validateDto($dto, ['update']);

        $this->entityManager->update($this->builder->updatePublisher($publisher, $dto));

        $result = $this->serialize(
            $this->createResponse(sprintf("Updated from %s to %s", $publisherName, $publisher->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Publisher $publisher,
    ): JsonResponse {
        $this->entityManager->delete($publisher, true);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s publisher was deleted successfully", $publisher->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), PublisherDto::class . '[]');

        foreach ($content as $index => $dto)
        {
            $bus->dispatch(new DeletePublisherMessage($dto));
        }

        $result = $this->serialize(
            sprintf("%s entities sent to be deleted", count($content)),
            'json');

        return JsonResponse::fromJsonString($result);
    }


    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), PublisherDto::class . '[]');
        foreach ($content as $index => $dto) {
            $bus->dispatch(new UpdatePublisherMessage($dto));
        }

        $result = $this->serialize(
            $this->createResponse(sprintf("%s entities were sent for update", count($content))),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), PublisherDto::class . '[]');
        foreach($content as $index => $dto)
        {
            $bus->dispatch(new CreatePublisherMessage($dto));
        }
        $result = $this->serialize(
            $this->createResponse(sprintf("%s entities were sent to be created", count($content))),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    public function createResponse(string $responseString): array
    {
        return ['Response' => $responseString];
    }
}
