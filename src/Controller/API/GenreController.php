<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\GenreBuilder;
use App\Dto\GenreAPIDto;
use App\Entity\Genres;
use App\Message\BulkCreateEntity;
use App\Repository\GenresRepository;
use App\Service\DatabaseService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v1/genre')]
class GenreController extends AbstractController
{
    public function __construct(
        private DatabaseService $dbService,
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $this->dbService->validateRequest($request);

        $errors = [];

        $content = $serializer->deserialize($request->getContent(), GenreAPIDto::class, 'json');

        $genres = [];

        $dto = $content;
        $this->dbService->validate($dto, $errors, ['create']);
        if (count($errors) > 0) {
            $message = [
                'Created' => 'Failed to create ' . $dto->getName(),
                'errors' => $errors
            ];
        } else {
            $genre = new GenreBuilder($dto)->build();

            $this->dbService->insert($genre);
            $genres[] = $genre;

            $message = [
                'genres' => $genres,
                'errors' => $errors
            ];
        }

        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        SerializerInterface $serializer,
        GenresRepository $genresRepository,
    ): JsonResponse {
        $genres = $genresRepository->findAll();
        $jsonContent = $serializer->serialize($genres, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        SerializerInterface $serializer,
        Genres $genre,
    ): JsonResponse {
        $jsonContent = $serializer->serialize($genre, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Genres $genre,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $dto = $serializer->deserialize($request->getContent(), GenreAPIDto::class, 'json');
        $errors = [];
        $genreName = $genre->getName();

        $this->dbService->validate($dto, $errors, ['update']);
        if (count($errors) > 0) {
            $message = [
                'Updated' => 'Failed to update ' . $dto->getName(),
                'errors' => $errors
            ];
        } else {
            $genre->setName($dto->getName());
            $this->dbService->flush();

            $message = [
                'Updated' => 'From ' . $genreName . ' To ' . $dto->getName(),
                'errors' => $errors
            ];
        }

        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Genres $genre,
        SerializerInterface $serializer,
        Request $request,
    ): JsonResponse {
        $dto = new GenreBuilder()->buildDTO($genre);

        $errors = [];
        $message = [];
        $this->dbService->validate($dto, $errors, ['delete']);

        if (count($errors) > 0) {
            $message = [
                'message' => $dto->getName() . " with id " . $dto->getId() .  " was not deleted. Error occurred",
                'errors' => $errors
            ];
        } else {
            $message = [
                'message' => $dto->getName() . " was successfully deleted",
                'errors' => $errors
            ];

            $this->dbService->softDelete($genre);
            $this->dbService->flush();
        }


        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    private function handleBulkCreate(array $contents, array &$errors): array
    {
        $genres = [];
        foreach ($contents as $index => $dto) {
            $validationErrors = [];
            $this->dbService->validate($dto, $validationErrors, ['create']);
            if (count($validationErrors) > 0) {
                $errors[] = [
                    'name' => $dto->getName(),
                    'error' => $validationErrors,
                    'id' => $index,
                ];

                continue;
            }
            $genre = new GenreBuilder($dto)->build();
            $this->dbService->insert($genre);
            $genres[] = $genre;
        }

        return $genres;
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        SerializerInterface $serializer,
        Request $request,
        GenresRepository $repository,
    ): JsonResponse {
        $content = $serializer->deserialize($request->getContent(), GenreAPIDto::class . '[]', 'json');
        $errors = [];
        $genres = [];

        foreach ($content as $index => $dto) {
            $validationErrors = [];

            $this->dbService->validate($dto, $validationErrors, ['delete']);
            if (count($validationErrors) > 0) {
                $errors[] = [
                    'id' => $dto->getId(),
                    'error' => $validationErrors,
                ];
                continue;
            }
            $genre = $repository->findOneById($dto->getId());
            $genres[] = $genre->getName();

            $this->dbService->softDelete($genre);
        }

        $this->dbService->flush();


        $arrayToSerialize = [
            'genresDeleted' => $genres,
            'errors' => $errors
        ];

        $jsonContent = $serializer->serialize($arrayToSerialize, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }


    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        Request $request,
        SerializerInterface $serializer,
        GenresRepository $repository,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $content = $serializer->deserialize($request->getContent(), GenreAPIDto::class . '[]', 'json');
        $errors = [];
        $genres = [];

        foreach ($content as $index => $dto) {
            $validationErrors = [];
            $this->dbService->validate($dto, $validationErrors, ['update']);
            if (count($validationErrors) > 0) {
                $errors[] = [
                    'name' => $dto->getName(),
                    'errors' => $validationErrors,
                    'id' => $index
                ];
                continue;
            }
            $genre = $this->entityManager->getRepository(GenresRepository::class)->findOneById($dto->getId());
            $genre->setName($dto->getName());
            $genres[] = $genre;
        }

        $this->dbService->flush();

        $arrayToSerialize = [
            'genresUpdated' => $genres,
            'errors' => $errors
        ];

        $jsonContent = $serializer->serialize($arrayToSerialize, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        Request $request,
        MessageBusInterface $bus,
        SerializerInterface $serializer
    ): JsonResponse {
        $this->dbService->validateRequest($request);

        $contents = $serializer->deserialize($request->getContent(), GenreAPIDto::class . '[]', 'json');
        $genres = [];
        $errors = [];
        foreach ($contents as $index => $dto) {
            $validationErrors = [];
            $this->dbService->validate($dto, $validationErrors, ['create']);
            if (count($validationErrors) > 0) {
                $errors[] = [
                    'name' => $dto->getName(),
                    'error' => $validationErrors,
                    'id' => $index,
                ];

                continue;
            }
            $genres[] = new GenreBuilder($dto)->build();
        }

        //pass on only the valid authors
        $envelope = $bus->dispatch(new BulkCreateEntity($genres));
        $message = [
            'envelope' => $envelope,
            'errors' => $errors
        ];

        $data = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($data);
    }
}
