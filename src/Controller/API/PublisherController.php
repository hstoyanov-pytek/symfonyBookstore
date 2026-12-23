<?php

declare(strict_types=1);

namespace App\Controller\API;

use App\Builder\PublisherBuilder;
use App\Dto\API\Filters\EntityFilterDto;
use App\Dto\API\EntityDto;
use App\Entity\Publisher;
use App\EntityManager\PublisherEntityManager;
use App\Interface\CommonAPIController;
use App\Message\API\CreatePublisherMessage;
use App\Message\API\UpdatePublisherMessage;
use App\Message\API\DeletePublisherMessage;
use App\Repository\PublisherRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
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
#[Route('/api/v1/publishers', name:'api_publisher')]
class PublisherController extends AbstractController implements CommonAPIController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private readonly PublisherRepository $repository,
        private PublisherEntityManager $entityManager,
        private PublisherBuilder $builder,
    ) {
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'publisher Name'}", summary: 'The name of the publisher to be inserted')]))]
    #[OAT\Response(response: 200,
        description: "Successfully created publisher Entity",
        )]
    #[OAT\Response(response: 401,
        description: "Unauthorized/Unauthenticated",
        )]
    #[Route('/create', methods: ['POST'])]
    public function create(#[MapRequestPayload(validationGroups:['create'])] EntityDto $dto): JsonResponse
    {
        $publisher = $this->builder->build($dto);
        $this->entityManager->create($publisher);

        return $this->json($this->createResponse(sprintf("%s was created", $publisher->getName())));
    }

    #[Route('/get', methods: ['GET'])]
    #[OAT\QueryParameter(name: "name[]",
        description: "Filters applied for the publishers. Filtering only by names. If any of the names fails validation the whole request is terminated and an exception is thrown",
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
        description: "Array of 20 publishers by default unless limit is set, paginated or would return an empty array if the page doesn't exist",
    )]
    public function getAll(#[MapQueryString(validationGroups: ['get'])] EntityFilterDto $queryDto,): JsonResponse
    {
        $publishers = empty($queryDto->getName()) ?
            $this->repository->fetchAll($queryDto->isAvailable()) :
            $this->repository->fetchEntitiesByFilter($queryDto->getName());

        if($queryDto->getPage() > $publishers->getNbPages())
        {
            return $this->json($this->repository->getEmptyArray());
        }

        $publishers->setCurrentPage($queryDto->getPage());
        $publishers->setMaxPerPage($queryDto->getLimit());

        return $this->json($publishers);
    }

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 400,
        description: "Bad Request, something went wrong",
    )]
    #[OAT\Response(response: 404,
        description: "publisher not found",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the publisher that matches the id",
    )]
    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(Publisher $publisher): JsonResponse {
        return $this->json($publisher);
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'publisher Name'}", summary: 'The new publisher name')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "publisher not found",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the publisher that matches the id",
    )]
    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        #[MapRequestPayload(validationGroups:['update'])] EntityDto $dto,
        Publisher $publisher): JsonResponse
    {
        $publisherName = $publisher->getName();
        $this->entityManager->update($this->builder->updatePublisher($publisher, $dto));
        return $this->json($this->createResponse(sprintf("Updated from %s to %s", $publisherName, $publisher->getName())));
    }

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "publisher not found",
    )]
    #[OAT\Response(response: 200,
        description: "A message with the name of the publisher that was successfully deleted",
    )]
    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(Publisher $publisher): JsonResponse
    {
        $this->entityManager->delete($publisher, true);

        return $this->json($this->createResponse(sprintf("%s publisher was deleted successfully", $publisher->getId())));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'id' : 'publisher id'}", summary: 'The id of the publishers we want to delete')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the amount of publisher entities were sent for deletion",
    )]
    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        #[MapRequestPayload(validationGroups:['delete'], type: EntityDto::class)] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach ($dtos as $index => $dto)
        {
            $bus->dispatch(new DeletePublisherMessage($dto));
        }

        return $this->json(sprintf("%s entities sent to be deleted", count($dtos)));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class),
        examples: [new OAT\Examples(example:'name', value: "{
            'id' : 'publisher Id',
            'name' : 'publisher Name'
            }", summary: 'The id and the name of the publisher that we want to update')]))]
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
            $bus->dispatch(new UpdatePublisherMessage($dto));
        }

        return $this->json($this->createResponse(sprintf("%s entities were sent for update", count($dtos))));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'publisher Name'}", summary: 'The name of the publisher to be inserted')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the amount of publisher entities were sent for creation",
    )]
    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        #[MapRequestPayload(type: EntityDto::class, validationGroups: ['create'])] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach($dtos as $index => $dto)
        {
            $bus->dispatch(new CreatePublisherMessage($dto));
        }

        return $this->json($this->createResponse(sprintf("%s entities were sent to be created", count($dtos))));
    }

    public function createResponse(string $responseString): array
    {
        return ['Response' => $responseString];
    }
}
