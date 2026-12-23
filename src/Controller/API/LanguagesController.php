<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\LanguageBuilder;
use App\Dto\API\Filters\EntityFilterDto;
use App\Dto\API\EntityDto;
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
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use OpenApi\Attributes as OAT;
use Nelmio\ApiDocBundle\Attribute\Model;

#[OAT\HeaderParameter(
    required: true,
    name: "x-authToken",
    parameter: "x-authToken",
    description: "The token to verify the identity of the user"
)]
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


    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'language Name'}", summary: 'The name of the language to be inserted')]))]
    #[OAT\Response(response: 200,
        description: "Successfully created language Entity",
        )]
    #[OAT\Response(response: 401,
        description: "Unauthorized/Unauthenticated",
        )]
    #[Route('/create', methods: ['POST'])]
    public function create(#[MapRequestPayload(validationGroups:['create'])] EntityDto $dto): JsonResponse
    {
        $language = $this->builder->build($dto);
        $this->entityManager->create($language);

        return $this->json($this->createResponse(sprintf("%s was created", $language->getName())));
    }

    #[Route('/get', methods: ['GET'])]
    #[OAT\QueryParameter(name: "name[]",
        description: "Filters applied for the languages. Filtering only by names. If any of the names fails validation the whole request is terminated and an exception is thrown",
    )]
    #[OAT\QueryParameter(name: "page",
        description: "Paging for the results returned from the query",
    )]
    #[OAT\QueryParameter(name: "limit",
        description: "Amount of results per query",
    )]
    #[OAT\Response(response: 401,
        description: "Unauthorized",
    )]
    #[OAT\Response(response: 400,
        description: "Bad Request",
    )]
    #[OAT\Response(response: 200,
        description: "Array of 20 languages by default unless limit is set, paginated or would return an empty array if the page doesn't exist",
    )]
    public function getAll(#[MapQueryString(validationGroups: ['get'])] EntityFilterDto $queryDto,): JsonResponse
    {
        $languages = empty($queryDto->getName()) ?
            $this->repository->fetchAll($queryDto->isAvailable()) :
            $this->repository->fetchEntitiesByFilter($queryDto->getName());

        if($queryDto->getPage() > $languages->getNbPages())
        {
            return $this->json($this->repository->getEmptyArray());
        }

        $languages->setCurrentPage($queryDto->getPage());
        $languages->setMaxPerPage($queryDto->getLimit());

        return $this->json($languages);
    }

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 400,
        description: "Bad Request, something went wrong",
    )]
    #[OAT\Response(response: 404,
        description: "language not found",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the language that matches the id",
    )]
    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(Language $language): JsonResponse {
        return $this->json($language);
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'language Name'}", summary: 'The new language name')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "language not found",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the language that matches the id",
    )]
    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        #[MapRequestPayload(validationGroups:['update'])] EntityDto $dto,
        Language $language): JsonResponse
    {
        $languageName = $language->getName();
        $this->entityManager->update($this->builder->updateLanguage($language, $dto));
        return $this->json($this->createResponse(sprintf("Updated from %s to %s", $languageName, $language->getName())));
    }

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "language not found",
    )]
    #[OAT\Response(response: 200,
        description: "A message with the name of the language that was successfully deleted",
    )]
    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(Language $language): JsonResponse
    {
        $this->entityManager->delete($language, true);

        return $this->json($this->createResponse(sprintf("%s language was deleted successfully", $language->getId())));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'id' : 'language id'}", summary: 'The id of the languages we want to delete')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the amount of language entities were sent for deletion",
    )]
    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        #[MapRequestPayload(validationGroups:['delete'], type: EntityDto::class)] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach ($dtos as $index => $dto)
        {
            $bus->dispatch(new DeleteLanguageMessage($dto));
        }

        return $this->json(sprintf("%s entities sent to be deleted", count($dtos)));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class),
        examples: [new OAT\Examples(example:'name', value: "{
            'id' : 'language Id',
            'name' : 'language Name'
            }", summary: 'The id and the name of the language that we want to update')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Amount of entities that were sent for update",
    )]
    #[Route('/update', methods: ['PUT', 'PATCH'])]
    public function updateBulk(
        #[MapRequestPayload(type: EntityDto::class, validationGroups: ['update'])] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach ($dtos as $index => $dto) {
            $bus->dispatch(new UpdateLanguageMessage($dto));
        }

        return $this->json($this->createResponse(sprintf("%s entities were sent for update", count($dtos))));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'language Name'}", summary: 'The name of the language to be inserted')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the amount of language entities were sent for creation",
    )]
    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        #[MapRequestPayload(type: EntityDto::class, validationGroups: ['create'])] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach($dtos as $index => $dto)
        {
            $bus->dispatch(new CreateLanguageMessage($dto));
        }

        return $this->json($this->createResponse(sprintf("%s entities were sent to be created", count($dtos))));
    }


    public function createResponse(string $responseString): array
    {
        return ['Response' => $responseString];
    }
}
