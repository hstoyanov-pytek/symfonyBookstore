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

        $content = json_decode($request->getContent(), true);
        $bulk = is_array($content[array_key_first($content)]);

        $authors = $bulk ? $this->handleBulkCreate($content)
                        : $this->handleSingleCreate($content);

        $jsonContent = $serializer->serialize($authors, 'json');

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

    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse{
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $content = $serializer->deserialize($request->getContent(), AuthorAPIDto::class.'[]', 'json');

        $errors = [];

        foreach($content as $index=>$dto)
        {
            $validationErrors = [];
            $this->dbService->validate($dto, $errors, ['update']);
            if(count($validationErrors) > 0)
            {
                $errors[] = [
                    'errors' => $validationErrors,
                    'id' => $index
                ];
                continue;
            }

            $author = new AuthorBuilder($dto)->build();
            $this->dbService->update($author);
        }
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

        $this->dbService->validate($dto, $errors, ['update']);
        if(count($errors) > 0)
        {
            throw new EntityNameInvalid($dto->getName());
        }

        $author = new AuthorBuilder($dto)->build();
        $this->dbService->update($author);
        $jsonContent = $serializer->serialize($author, 'json');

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

        if(count($errors) > 0)
        {
            throw new EntityNotFound(Author::class);
        }

        $message = [
            'message' => $author->getName() . " was successfully deleted",
        ];

        $this->dbService->softDelete($author);

        $jsonContent = $serializer->serialize($message , 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    private function handleBulkCreate(array $contents, array& $errors): array
    {
        $authors = [];
        foreach($contents as $index => $content)
        {
            $dto = new AuthorAPIDto();
            $dto->setName($content ?? '');

            $validationErrors = [];
            $this->dbService->validate($dto, $errors, ['create']);
            if(count($validationErrors) > 0)
            {
                $errors[] = [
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

    private function handleSingleCreate(array $content): array
    {
        $dto = new AuthorAPIDto();
        $dto->setName($content['name'] ?? '');

        $errors = [];
        $this->dbService->validate($dto, $errors, ['create']);
        if(count($errors) > 0)
        {
            throw new EntityNameInvalid($content['name']);
        }
        $author = new AuthorBuilder($dto)->build();

        $this->dbService->insert($author);

        return [$author];
    }
}
