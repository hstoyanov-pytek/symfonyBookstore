<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\GenreBuilder;
use App\Dto\API\Filters\GenreFilterDto;
use App\Dto\API\GenreDto;
use App\Dto\FiltersDTO;
use App\Entity\Genre;
use App\EntityManager\GenreEntityManager;
use App\Message\API\CreateGenreMessage;
use App\Message\API\DeleteGenreMessage;
use App\Message\API\UpdateGenreMessage;
use App\Repository\GenreRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/genre', name: 'api_genre')]
class GenreController extends AbstractController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private readonly GenreRepository $repository,
        private GenreEntityManager $entityManager,
        private GenreBuilder $builder,
    ) {
    }

    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        $dto = $this->deserialize($request->getContent(), GenreDto::class);
        $this->validateDto($dto, ['create']);

        $genre = $this->builder->build($dto);

        $this->entityManager->create($genre);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s was created", $genre())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        if(isset($request->query->all()['filters']))
        {
            $filters = $request->query->all()['filters'];
            $dtos = [];
            foreach($filters as $index => $name)
            {
                $dto = new GenreFilterDto()->setName($name);
                $this->validateDto($dto, ['get']);
                $dtos[] = $dto;
            }

            $genres = $this->repository->fetchEntitiesByFilter($dtos);
        }
        else
        {
            $genres = $this->repository->fetchAll($request->query->get('available')? true : false);
        }
        $currentPage = (int)$request->query->get('page', 1) > $genres->getNbPages() ?
            $genres->getNbPages()
            :(int)$request->query->get('page', 1);

        $genres->setCurrentPage($currentPage);
        $genres->setMaxPerPage(20);

        return $this->json($genres);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Genre $genre,
    ): JsonResponse {
            $jsonContent = $this->serialize($genre, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Genre $genre,
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);
        $genreName = $genre->getName();

        $dto = $this->deserialize($request->getContent(), GenreDto::class);

        $this->validateDto($dto, ['update']);

        $this->entityManager->update($this->builder->updateGenre($genre, $dto));

        $result = $this->serialize(
            $this->createResponse(sprintf("Updated from %s to %s", $genreName, $genre->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Genre $genre,
    ): JsonResponse {
                    $this->entityManager->delete($genre, true);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s genre was deleted successfully", $genre->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), GenreDto::class . '[]');

        foreach ($content as $index => $dto)
        {
            $bus->dispatch(new DeleteGenreMessage($dto));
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

        $content = $this->deserialize($request->getContent(), GenreDto::class . '[]');
        foreach ($content as $index => $dto) {
            $bus->dispatch(new UpdateGenreMessage($dto));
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

        $content = $this->deserialize($request->getContent(), GenreDto::class . '[]');
        foreach($content as $index => $dto)
        {
            $bus->dispatch(new CreateGenreMessage($dto));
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
