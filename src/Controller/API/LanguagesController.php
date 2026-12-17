<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\LanguageBuilder;
use App\Dto\LanguageAPIDto;
use App\Entity\Languages;
use App\Message\BulkCreateEntity;
use App\Repository\LanguagesRepository;
use App\Service\DatabaseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v1/languages')]
class LanguagesController extends AbstractController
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
        $this->dbService->validateRequest($request);

        $errors = [];

        $content = $serializer->deserialize($request->getContent(), LanguageAPIDto::class, 'json');

        $languages = [];

        $dto = $content;
        $this->dbService->validate($dto, $errors, ['create']);
        if (count($errors) > 0) {
            $message = [
                'Created' => 'Failed to create ' . $dto->getName(),
                'errors' => $errors
            ];
        } else {
            $language = new LanguageBuilder($dto)->build();

            $this->dbService->insert($language);
            $languages[] = $language;

            $message = [
                'languages' => $languages,
                'errors' => $errors
            ];
        }

        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        SerializerInterface $serializer,
        LanguagesRepository $repository,
    ): JsonResponse {
        $languages = $repository->findAll();
        $jsonContent = $serializer->serialize($languages, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        SerializerInterface $serializer,
        Languages $language,
    ): JsonResponse {
        $jsonContent = $serializer->serialize($language, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Languages $language,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $dto = $serializer->deserialize($request->getContent(), LanguageAPIDto::class, 'json');
        $errors = [];
        $languageName = $language->getName();

        $this->dbService->validate($dto, $errors, ['update']);
        if (count($errors) > 0) {
            $message = [
                'Updated' => 'Failed to update ' . $dto->getName(),
                'errors' => $errors
            ];
        } else {
            $language->setName($dto->getName());
            $this->dbService->flush();

            $message = [
                'Updated' => 'From ' . $languageName . ' To ' . $dto->getName(),
                'errors' => $errors
            ];
        }

        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Languages $language,
        SerializerInterface $serializer,
        Request $request,
    ): JsonResponse {
        $dto = new LanguageBuilder()->buildDTO($language);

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

            $this->dbService->softDelete($language);
            $this->dbService->flush();
        }


        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    private function handleBulkCreate(array $contents, array &$errors): array
    {
        $languages = [];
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
            $language = new LanguageBuilder($dto)->build();
            $this->dbService->insert($language);
            $languages[] = $language;
        }

        return $languages;
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        SerializerInterface $serializer,
        Request $request,
        LanguagesRepository $repository,
    ): JsonResponse {
        $content = $serializer->deserialize($request->getContent(), LanguageAPIDto::class . '[]', 'json');
        $errors = [];
        $languages = [];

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
            $language = $repository->findOneById($dto->getId());
            $languages[] = $language->getName();

            $this->dbService->softDelete($language);
        }

        $this->dbService->flush();


        $arrayToSerialize = [
            'languages Deleted' => $languages,
            'errors' => $errors
        ];

        $jsonContent = $serializer->serialize($arrayToSerialize, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }


    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        Request $request,
        SerializerInterface $serializer,
        LanguagesRepository $repository,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $content = $serializer->deserialize($request->getContent(), LanguageAPIDto::class . '[]', 'json');
        $errors = [];
        $languages = [];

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
            $language = $repository->findOneById($dto->getId());
            $language->setName($dto->getName());
            $languages[] = $language;
        }

        $this->dbService->flush();

        $arrayToSerialize = [
            'languages updated' => $language,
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

        $contents = $serializer->deserialize($request->getContent(), LanguageAPIDto::class . '[]', 'json');
        $languages = [];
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
            $languages[] = new LanguageBuilder($dto)->build();
        }

        //pass on only the valid authors
        $envelope = $bus->dispatch(new BulkCreateEntity($languages));
        $message = [
            'envelope' => $envelope,
            'errors' => $errors
        ];

        $data = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($data);
    }
}
