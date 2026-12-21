<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\AuthorBuilder;
use App\Dto\API\AuthorDto;
use App\Dto\FiltersDTO;
use App\Entity\Author;
use App\EntityManager\AuthorEntityManager;
use App\Message\API\CreateAuthorMessage;
use App\Message\API\DeleteAuthorMessage;
use App\Message\API\UpdateAuthorMessage;
use App\Repository\AuthorRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/v1/author', name: 'api_author')]
class AuthorController extends AbstractController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private readonly AuthorRepository $repository,
        private AuthorEntityManager $entityManager,
        private AuthorBuilder $builder,
    ) {
    }

    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        dump("deserializing");
        $dto = $this->deserialize($request->getContent(), AuthorDto::class);
        $this->validateDto($dto, ['create']);

        $author = $this->builder->build($dto);

        $this->entityManager->create($author);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s was created", $author->getName())),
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

        $authors = $this->repository->fetchByFilter($filtersDTO, $request->query->get('available', true));
        $authors->setCurrentPage($request->query->get('page', 1));
        $authors->setMaxPerPage(20);

        $jsonContent = $this->serialize($authors, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Author $author,
    ): JsonResponse {
            $jsonContent = $this->serialize($author, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Author $author,
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);
        $authorName = $author->getName();

        $dto = $this->deserialize($request->getContent(), AuthorDto::class);

        $this->validateDto($dto, ['update']);

        $this->entityManager->update($this->builder->updateAuthor($author, $dto));

        $result = $this->serialize(
            $this->createResponse(sprintf("Updated from %s to %s", $authorName, $author->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Author $author,
    ): JsonResponse {
        $this->entityManager->delete($author, true);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s author was deleted successfully", $author->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), AuthorDto::class . '[]');

        foreach ($content as $index => $dto)
        {
            $bus->dispatch(new DeleteAuthorMessage($dto));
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

        $content = $this->deserialize($request->getContent(), AuthorDto::class . '[]');
        foreach ($content as $index => $dto) {
            $bus->dispatch(new UpdateAuthorMessage($dto));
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

        $content = $this->deserialize($request->getContent(), AuthorDto::class . '[]');
        foreach($content as $index => $dto)
        {
            $bus->dispatch(new CreateAuthorMessage($dto));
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
