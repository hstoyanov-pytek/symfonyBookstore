<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\LanguageBuilder;
use App\Dto\API\Filters\LanguageFilterDto;
use App\Dto\API\LanguageDto;
use App\Dto\FiltersDTO;
use App\Entity\Language;
use App\EntityManager\LanguageEntityManager;
use App\Message\API\CreateLanguageMessage;
use App\Message\API\DeleteLanguageMessage;
use App\Message\API\UpdateLanguageMessage;
use App\Repository\LanguageRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/v1/languages', name:'api_language')]
class LanguagesController extends AbstractController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private readonly LanguageRepository $repository,
        private LanguageEntityManager $entityManager,
        private LanguageBuilder $builder,
    ) {
    }

    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        $dto = $this->deserialize($request->getContent(), LanguageDto::class);
        $this->validateDto($dto, ['create']);

        $language = $this->builder->build($dto);

        $this->entityManager->create($language);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s was created", $language())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/get', methods: ['GET'])]
    public function getAll(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        if(isset($request->query->all()['filters']))
        {
            $filters = $request->query->all()['filters'];
            $dtos = [];
            foreach($filters as $index => $name)
            {
                $dto = new LanguageFilterDto()->setName($name);
                $this->validateDto($dto, ['get']);
                $dtos[] = $dto;
            }

            $languages = $this->repository->fetchEntitiesByFilter($dtos);
        }
        else
        {
            $languages = $this->repository->fetchAll($request->query->get('available')? true : false);
        }
        $currentPage = (int)$request->query->get('page', 1) > $languages->getNbPages() ?
            $languages->getNbPages()
            :(int)$request->query->get('page', 1);

        $languages->setCurrentPage($currentPage);
        $languages->setMaxPerPage(20);

        return $this->json($languages);
    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Language $language,
    ): JsonResponse {
            $jsonContent = $this->serialize($language, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Language $language,
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);
        $languageName = $language->getName();

        $dto = $this->deserialize($request->getContent(), LanguageDto::class);

        $this->validateDto($dto, ['update']);

        $this->entityManager->update($this->builder->updateLanguage($language, $dto));

        $result = $this->serialize(
            $this->createResponse(sprintf("Updated from %s to %s", $languageName, $language->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Language $language,
    ): JsonResponse {
        $this->entityManager->delete($language, true);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s language was deleted successfully", $language->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), LanguageDto::class . '[]');

        foreach ($content as $index => $dto)
        {
            $bus->dispatch(new DeleteLanguageMessage($dto));
        }

        $result = $this->serialize(
            sprintf("%s entities sent to be deleted", count($content)),
            'json');

        return JsonResponse::fromJsonString($result);
    }


    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), LanguageDto::class . '[]');
        foreach ($content as $index => $dto) {
            $bus->dispatch(new UpdateLanguageMessage($dto));
        }

        $result = $this->serialize(
            $this->createResponse(sprintf("%s entities were sent for update", count($content))),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), LanguageDto::class . '[]');
        foreach($content as $index => $dto)
        {
            $bus->dispatch(new CreateLanguageMessage($dto));
        }
        $result = $this->serialize(
            $this->createResponse(sprintf("%s entities were sent to be created", count($content))),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    public function createResponse(string $responseString): array
    {
        return ['Response' => $responseString];
    }
}
