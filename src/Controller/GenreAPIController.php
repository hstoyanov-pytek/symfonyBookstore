<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Genres;
use App\Repository\BookRepository;
use App\Repository\GenresRepository;
use App\Service\DatabaseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v1/genre')]
class GenreAPIController extends AbstractController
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
        $content = json_decode($request->getContent(), true);
        $response = null;

        if (empty($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $genre = new Genres();
            $genre->setName($content['name']);

            $response = $this->dbService->insert($genre);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        SerializerInterface $serializer,
        GenresRepository $genreRepository,
    ): JsonResponse {
        $genres = $genreRepository->findAll();
        $jsonContent = $serializer->serialize($genres, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Genres $genre,
        SerializerInterface $serializer,
    ): JsonResponse {
        $jsonContent = $serializer->serialize($genre, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Genres $genre,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $content = $request->getContent();
        $response = null;

        if (!$this->dbService->validateString($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $validatedContent = json_decode($content, true);
            $genre->setName($validatedContent['name']);

            $response = $this->dbService->update($genre);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Genres $genre,
        SerializerInterface $serializer,
    ): JsonResponse {
        // flushes all the updates
        $response = $this->dbService->softDelete($genre);

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }
}
