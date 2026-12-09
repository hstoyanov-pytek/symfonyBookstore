<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Author;
use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use App\Service\DatabaseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v1/author')]
class AuthorAPIController extends AbstractController
{
    public function __construct(
        private DatabaseService $dbService,
    ) {
    }

    #[Route('/create/', methods: ['POST'])]
    public function create(
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $content = json_decode($request->getContent(), true);
        $response = null;

        if (empty($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $author = new Author();
            $author->setName($content['name']);

            $response = $this->dbService->insert($author);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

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
        Author $author,
        SerializerInterface $serializer,
    ): JsonResponse {
        $jsonContent = $serializer->serialize($author, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT'])]
    public function update(
        Author $author,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $content = $request->getContent();
        $response = null;

        if (!$this->dbService->validateString($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $validatedContent = json_decode($content, true);
            $author->setName($validatedContent['name']);

            $response = $this->dbService->update($author);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/edit/{id}', methods: ['PATCH'])]
    public function modify(
        Author $author,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $content = $request->getContent();
        $response = null;

        if (!$this->dbService->validateString($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $validatedContent = json_decode($content, true);
            $author->setName($validatedContent['name']);

            $response = $this->dbService->update($author);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Author $author,
        SerializerInterface $serializer,
        Request $request,
        BookRepository $bookRepository,
    ): JsonResponse {
        $affectedBooks = $bookRepository->fetchAllByAuthor($author->getName());

        foreach ($affectedBooks as $book) {
            $book->setAuthor(null);
            $this->dbService->update($book);
        }

        $response = $this->dbService->delete($author);

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }
}
