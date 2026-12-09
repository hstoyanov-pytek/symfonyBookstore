<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Publisher;
use App\Repository\BookRepository;
use App\Repository\PublisherRepository;
use App\Service\DatabaseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v1/publisher')]
class PublisherAPIController extends AbstractController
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
            $publisher = new Publisher();
            $publisher->setName($content['name']);

            $response = $this->dbService->insert($publisher);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        SerializerInterface $serializer,
        PublisherRepository $publisherRepository,
    ): JsonResponse {
        $publishers = $publisherRepository->findAll();
        $jsonContent = $serializer->serialize($publishers, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Publisher $publisher,
        SerializerInterface $serializer,
    ): JsonResponse {
        $jsonContent = $serializer->serialize($publisher, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT'])]
    public function update(
        Publisher $publisher,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $content = $request->getContent();
        $response = null;

        if (!$this->dbService->validateString($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $validatedContent = json_decode($content, true);
            $publisher->setName($validatedContent['name']);

            $response = $this->dbService->update($publisher);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/edit/{id}', methods: ['PATCH'])]
    public function modify(
        Publisher $publisher,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $content = $request->getContent();
        $response = null;

        if (!$this->dbService->validateString($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $validatedContent = json_decode($content, true);
            $publisher->setName($validatedContent['name']);

            $response = $this->dbService->update($publisher);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Publisher $publisher,
        SerializerInterface $serializer,
        BookRepository $bookRepository,
    ): JsonResponse {
        $affectedBooks = $bookRepository->fetchAllByPublisher($publisher->getName());

        foreach ($affectedBooks as $book) {
            $book->setPublisher(null);
            $this->dbService->update($book);
        }

        $response = $this->dbService->delete($publisher);

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }
}
