<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\PublisherBuilder;
use App\Dto\API\PublisherDto;
use App\Entity\Publisher;
use App\EntityManager\PublisherEntityManager;
use App\Message\CreateEntity;
use App\Message\DeleteEntity;
use App\Repository\PublisherRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/v1/publisher')]
class PublisherController extends AbstractController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private readonly PublisherRepository $repository,
        private PublisherEntityManager $entityManager,
    ) {
    }

    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        $errors = [];

        $dto = $this->deserialize($request->getContent(), PublisherDto::class);
        $this->validateDto($dto, $errors, ['create']);
        $publisher = new PublisherBuilder($dto)->build();

        $this->entityManager->create($publisher);

        $result = $this->serialize($publisher, 'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
    ): JsonResponse {
        $publishers = $this->repository->findAll();
        $jsonContent = $this->serialize($publishers, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Publisher $publisher,
    ): JsonResponse {
            $jsonContent = $this->serialize($publisher, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Publisher $publisher,
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);
        $dto = $this->deserialize($request->getContent(), PublisherDto::class);
        $publisherName = $publisher->getName();

        $this->validateDto($dto, ['update']);
        $publisher->setName($dto->getName());

        $this->entityManager->update($publisher);

        $jsonContent = $this->serialize(['Updated' => 'From ' . $publisherName . ' To ' . $dto->getName()], 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Publisher $publisher,
    ): JsonResponse {
        $dto = new PublisherBuilder(null)->buildDTO($publisher);
        $publisherName = $publisher->getName();
        $this->validateDto($dto, ['delete']);

        $this->entityManager->delete($publisher, true);

        $result = $this->serialize(sprintf("%s publisher was deleted successfully", $publisherName), 'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), PublisherDto::class . '[]');

        foreach ($content as $index => $dto)
        {
            $bus->dispatch(new DeleteEntity($dto));
        }

        dd($content);
        $data = $this->serialize("Delete request sent", 'json');

        return JsonResponse::fromJsonString($data);
    }


    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        Request $request,
    ): JsonResponse {
        if ('json' !== $request->getContentTypeFormat()) {
            throw new BadRequestException('Unsupported content format');
        }
        $content = $this->deserialize($request->getContent(), PublisherDto::class . '[]', 'json');
        $errors = [];
        $publishers = [];

        foreach ($content as $index => $dto) {
            $validationErrors = [];
            $this->validateDto($dto, ['update']);
            if (count($validationErrors) > 0) {
                $errors[] = [
                    'name' => $dto->getName(),
                    'errors' => $validationErrors,
                    'id' => $index
                ];
                continue;
            }
            $publisher = $this->repository->findOneById($dto->getId());
            $publisher->setName($dto->getName());
            $publishers[] = $publisher;
        }

        // $this->dbService->flush();

        $arrayToSerialize = [
            'publishers updated' => $publishers,
            'errors' => $errors
        ];

        $jsonContent = $this->serialize($arrayToSerialize, 'json');

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), PublisherDto::class . '[]');
        foreach($content as $index => $dto)
        {
            $bus->dispatch(new CreateEntity($dto));
        }
        $data = $this->serialize("Sent", 'json');

        return JsonResponse::fromJsonString($data);
    }
}
