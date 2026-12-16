<?php

declare(strict_types=1);

namespace App\Controller;

use App\Builder\PublisherBuilder;
use App\Dto\PublisherAPIDto;
use App\Entity\Publisher;
use App\Message\BulkCreateEntity;
use App\Repository\PublisherRepository;
use App\Service\DatabaseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/v1/publisher')]
class PublisherAPIController extends AbstractController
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

        $content = $serializer->deserialize($request->getContent(), PublisherAPIDto::class, 'json');

        $publishers = [];

        $dto = $content;
        $this->dbService->validate($dto, $errors, ['create']);
        if (count($errors) > 0) {
            $message = [
                'Created' => 'Failed to create ' . $dto->getName(),
                'errors' => $errors
            ];
        } else {
            $publisher = new PublisherBuilder($dto)->build();

            $this->dbService->insert($publisher);
            $publishers[] = $publisher;

            $message = [
                'publishers' => $publishers,
                'errors' => $errors
            ];
        }

        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        SerializerInterface $serializer,
        PublisherRepository $repository,
    ): JsonResponse {
        $publishers = $repository->findAll();
        $jsonContent = $serializer->serialize($publishers, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        SerializerInterface $serializer,
        Publisher $publisher,
    ): JsonResponse {
        $jsonContent = $serializer->serialize($publisher, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Publisher $publisher,
        Request $request,
        SerializerInterface $serializer,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $dto = $serializer->deserialize($request->getContent(), PublisherAPIDto::class, 'json');
        $errors = [];
        $publisherName = $publisher->getName();

        $this->dbService->validate($dto, $errors, ['update']);
        if (count($errors) > 0) {
            $message = [
                'Updated' => 'Failed to update ' . $dto->getName(),
                'errors' => $errors
            ];
        } else {
            $publisher->setName($dto->getName());
            $this->dbService->flush();

            $message = [
                'Updated' => 'From ' . $publisherName . ' To ' . $dto->getName(),
                'errors' => $errors
            ];
        }

        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Publisher $publisher,
        SerializerInterface $serializer,
        Request $request,
    ): JsonResponse {
        $dto = new PublisherBuilder()->buildDTO($publisher);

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

            $this->dbService->softDelete($publisher);
            $this->dbService->flush();
        }


        $jsonContent = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    private function handleBulkCreate(array $contents, array &$errors): array
    {
        $publishers = [];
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
            $publisher = new PublisherBuilder($dto)->build();
            $this->dbService->insert($publisher);
            $publishers[] = $publisher;
        }

        return $publishers;
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        SerializerInterface $serializer,
        Request $request,
        PublisherRepository $repository,
    ): JsonResponse {
        $content = $serializer->deserialize($request->getContent(), PublisherAPIDto::class . '[]', 'json');
        $errors = [];
        $publishers = [];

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
            $publisher = $repository->findOneById($dto->getId());
            $publishers[] = $publisher->getName();

            $this->dbService->softDelete($publisher);
        }

        $this->dbService->flush();


        $arrayToSerialize = [
            'publisherDeleted' => $publishers,
            'errors' => $errors
        ];

        $jsonContent = $serializer->serialize($arrayToSerialize, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }


    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        Request $request,
        SerializerInterface $serializer,
        PublisherRepository $repository,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $content = $serializer->deserialize($request->getContent(), PublisherAPIDto::class . '[]', 'json');
        $errors = [];
        $publishers = [];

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
            $publisher = $repository->findOneById($dto->getId());
            $publisher->setName($dto->getName());
            $publishers[] = $publisher;
        }

        $this->dbService->flush();

        $arrayToSerialize = [
            'publishers updated' => $publishers,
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

        $contents = $serializer->deserialize($request->getContent(), PublisherAPIDto::class . '[]', 'json');
        $publishers = [];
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
            $publishers[] = new PublisherBuilder($dto)->build();
        }

        //pass on only the valid authors
        $envelope = $bus->dispatch(new BulkCreateEntity($publishers));
        $message = [
            'envelope' => $envelope,
            'errors' => $errors
        ];

        $data = $serializer->serialize($message, 'json');

        return JsonResponse::fromJsonString($data);
    }
}
