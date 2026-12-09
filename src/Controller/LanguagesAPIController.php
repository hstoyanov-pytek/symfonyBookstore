<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Languages;
use App\Repository\BookRepository;
use App\Repository\LanguagesRepository;
use App\Service\DatabaseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v1/languages')]
class LanguagesAPIController extends AbstractController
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
            $language = new Languages();
            $language->setName($content['name']);

            $response = $this->dbService->insert($language);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        SerializerInterface $serializer,
        LanguagesRepository $languagesRepository,
    ): JsonResponse {
        $languages = $languagesRepository->findAll();
        $jsonContent = $serializer->serialize($languages, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Languages $language,
        SerializerInterface $serializer,
    ): JsonResponse {
        $jsonContent = $serializer->serialize($language, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT'])]
    public function update(
        Languages $language,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $content = $request->getContent();
        $response = null;

        if (!$this->dbService->validateString($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $validatedContent = json_decode($content, true);
            $language->setName($validatedContent['name']);

            $response = $this->dbService->update($language);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/edit/{id}', methods: ['PATCH'])]
    public function modify(
        Languages $language,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        $content = $request->getContent();
        $response = null;

        if (!$this->dbService->validateString($content)) {
            $response = new Response('Error no content was sent', Response::HTTP_BAD_REQUEST, ['content-type' => 'text/html']);
        } else {
            $validatedContent = json_decode($content, true);
            $language->setName($validatedContent['name']);

            $response = $this->dbService->update($language);
        }

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Languages $language,
        SerializerInterface $serializer,
        Request $request,
        BookRepository $bookRepository,
    ): JsonResponse {
        $affectedBooks = $bookRepository->fetchAllByLanguage($language->getName());

        foreach ($affectedBooks as $book) {
            $book->removeLanguage($language);
            $language->removeBook($book);
            $this->dbService->update($book);
            $this->dbService->update($language);
        }

        $response = $this->dbService->delete($language);

        $jsonContent = $serializer->serialize($response->getContent(), 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }
}
