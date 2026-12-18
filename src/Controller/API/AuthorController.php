<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Dto\API\AuthorDto;
use App\Entity\Author;
use App\Message\CreateEntity;
use App\Repository\AuthorRepository;
use App\Service\DatabaseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use App\Builder\AuthorBuilder;

#[Route('/v1/author')]
class AuthorController extends AbstractController
{
    public function __construct(
        private DatabaseService $dbService,
        private AuthorBuilder $authorBuilder
    ) {
    }

    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $this->dbService->validateRequest($request);

        $errors = [];

        $content = $serializer->deserialize($request->getContent(), AuthorDto::class, 'json');

        $authors = [];

        $dto = $content;
        $this->dbService->validate($dto, $errors, ['create']);
        if (count($errors) > 0) {
            $message = [
                'Created' => 'Failed to create ' . $dto->getName(),
                'errors' => $errors
            ];
        } else {
            $author = new AuthorBuilder($dto)->build();

            $this->dbService->insert($author);
            $authors[] = $author;

            $message = [
                'authors' => $authors,
                'errors' => $errors
            ];
        }

        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        SerializerInterface $serializer,
        AuthorRepository $repository,
    ): JsonResponse {
        $authors = $repository->findAll();
        $jsonContent = $serializer->serialize($authors, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        SerializerInterface $serializer,
        Author $author,
    ): JsonResponse {
        $jsonContent = $serializer->serialize($author, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Author $author,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $dto = $serializer->deserialize($request->getContent(), AuthorDto::class, 'json');
        $errors = [];
        $authorName = $author->getName();

        $this->dbService->validate($dto, $errors, ['update']);
        if (count($errors) > 0) {
            $message = [
                'Updated' => 'Failed to update ' . $dto->getName(),
                'errors' => $errors
            ];
        } else {
            $author->setName($dto->getName());
            $this->dbService->flush();

            $message = [
                'Updated' => 'From ' . $authorName . ' To ' . $dto->getName(),
                'errors' => $errors
            ];
        }

        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Author $author,
        SerializerInterface $serializer,
        Request $request,
    ): JsonResponse {
        $dto = new AuthorBuilder()->buildDTO($author);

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

            $this->dbService->softDelete($author);
            $this->dbService->flush();
        }


        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }
    /**
     * @return Author[]
     * @param array<int,mixed> $contents
     * @param array<int,mixed> $errors
     */
    private function handleBulkCreate(array $contents, array &$errors): array
    {
        $authors = [];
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
            $author = new AuthorBuilder($dto)->build();
            $authors[] = $author;
        }

        return $authors;
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        SerializerInterface $serializer,
        Request $request,
        AuthorRepository $repository,
    ): JsonResponse {
        $content = $serializer->deserialize($request->getContent(), AuthorDto::class . '[]', 'json');
        $errors = [];
        $authors = [];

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
            $author = $repository->findOneById($dto->getId());
            $authors[] = $author->getName();

            $this->dbService->softDelete($author);
        }

        $this->dbService->flush();


        $arrayToSerialize = [
            'authorsDeleted' => $authors,
            'errors' => $errors
        ];

        $jsonContent = $serializer->serialize($arrayToSerialize, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }


    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        Request $request,
        SerializerInterface $serializer,
        MessageBusInterface $bus,
        AuthorRepository $repository,
    ): JsonResponse {
        $this->dbService->validateRequest($request);

        $content = $serializer->deserialize($request->getContent(), AuthorDto::class . '[]', 'json');
        $errors = [];
        $authors = [];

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
            $author = $repository->findOneById($dto->getId());
            $author->setName($dto->getName());
            $authors[] = $author;
        }

        $this->dbService->flush();

        $arrayToSerialize = [
            'genresUpdated' => $authors,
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

        $contents = $serializer->deserialize($request->getContent(), AuthorDto::class . '[]', 'json');
        $authors = [];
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
            $authors[] = new AuthorBuilder($dto)->build();
        }
        // $authors = [null];
        //pass on only the valid authors
        $envelope = $bus->dispatch(new CreateEntity($authors));
        $message = [
            'envelope' => $envelope,
            'errors' => $errors
        ];

        $data = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($data);
    }
}
