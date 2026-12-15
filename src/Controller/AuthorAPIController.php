<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\AuthorAPIDto;
use App\Entity\Author;
use App\Exception\EntityNameInvalid;
use App\Exception\EntityNotFound;
use App\Repository\AuthorRepository;
use App\Service\DatabaseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use App\Builder\AuthorBuilder;

#[Route('/v1/author')]
class AuthorAPIController extends AbstractController
{
    public function __construct(
        private DatabaseService $dbService,
    ) {
    }

    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $requestEntries = json_decode($request->getContent(), true);

        $errors = [];
        $bulk = count($requestEntries) > 1;

        $content = $bulk ? $serializer->deserialize($request->getContent(), AuthorAPIDto::class . '[]', 'json')
                        : $serializer->deserialize($request->getContent(), AuthorAPIDto::class, 'json');

        $authors = $bulk ? $this->handleBulkCreate($content, $errors)
                        : $this->handleSingleCreate($content);


        $serializedMessage = [
            'authors' => $authors,
            'errors' => $errors
        ];

        $jsonContent = $serializer->serialize($serializedMessage, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        SerializerInterface $serializer,
        AuthorRepository $authorRepository,
    ): JsonResponse {
        $authors = $authorRepository->findAll();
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
        $content = $request->getContent();
        $dto = $serializer->deserialize($content, AuthorAPIDto::class, 'json');
        $errors = [];
        $authorName = $author->getName();

        $this->dbService->validate($dto, $errors, ['update']);
        if (count($errors) > 0) {
            throw new EntityNameInvalid($dto->getName());
        }
        $author->setName($dto->getName());
        $this->dbService->flush();

        $arrayToSerialize = [
            'Updated' => 'From ' . $authorName . ' To ' . $dto->getName(),
            'errors' => $errors
        ];

        $jsonContent = $serializer->serialize($arrayToSerialize, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Author $author,
        SerializerInterface $serializer,
        Request $request,
    ): JsonResponse {
        $dto = new AuthorAPIDto();
        $dto->setDeleted($author->isDeleted());

        $errors = [];
        $this->dbService->validate($dto, $errors, ['delete']);

        if (count($errors) > 0) {
            throw new EntityNotFound(Author::class);
        }

        $message = [
            'message' => $author->getName() . " was successfully deleted",
        ];

        $this->dbService->softDelete($author);
        $this->dbService->flush();
        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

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
            $this->dbService->insert($author);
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
        $content = $serializer->deserialize($request->getContent(), AuthorAPIDto::class . '[]', 'json');
        $errors = [];
        $authors = [];

        foreach ($content as $index => $dto) {
            $validationErrors = [];
            $author = $repository->findOneById($dto->getId());
            // dd($author);
            $this->dbService->validate($author, $validationErrors);

            $dto = new AuthorBuilder()->buildDTO($author);

            $this->dbService->validate($dto, $validationErrors, ['delete']);
            if (count($validationErrors) > 0) {
                $errors[] = [
                    'id' => $dto->getId(),
                    'error' => $validationErrors,
                ];
                continue;
            }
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
        AuthorRepository $repository,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $content = $serializer->deserialize($request->getContent(), AuthorAPIDto::class . '[]', 'json');

        $errors = [];
        $ids = [];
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
            'authorsUpdated' => $authors,
            'errors' => $errors
        ];

        $jsonContent = $serializer->serialize($arrayToSerialize, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    private function handleSingleCreate(AuthorAPIDto $dto): array
    {
        $errors = [];
        $this->dbService->validate($dto, $errors, ['create']);
        if (count($errors) > 0) {
            throw new EntityNameInvalid($dto->getName());
        }
        $author = new AuthorBuilder($dto)->build();

        $this->dbService->insert($author);

        return [$author];
    }
}
