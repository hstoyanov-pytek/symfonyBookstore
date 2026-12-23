<?php

declare(strict_types=1);

namespace App\Controller\API;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OAT;
use App\Entity\Author;
use App\Builder\AuthorBuilder;
use App\Dto\API\EntityDto;
use App\Dto\API\Filters\EntityFilterDto;
use App\EntityManager\AuthorEntityManager;
use App\Message\API\CreateAuthorMessage;
use App\Message\API\DeleteAuthorMessage;
use App\Message\API\UpdateAuthorMessage;
use App\Repository\AuthorRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;


#[OAT\HeaderParameter(
    required: true,
    name: "x-authToken",
    parameter: "x-authToken",
    description: "The token to verify the identity of the user"
)]
#[Route('/api/v1/authors', name: 'api_author')]
class AuthorController extends AbstractController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private readonly AuthorRepository $repository,
        private AuthorEntityManager $entityManager,
        private AuthorBuilder $builder,
    ) {
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'Author Name'}", summary: 'The name of the author to be inserted')]))]
    #[OAT\Response(response: 200,
        description: "Successfully created Author Entity",
        )]
    #[OAT\Response(response: 401,
        description: "Unauthorized/Unauthenticated",
        )]
    #[Route('/create', methods: ['POST'])]
    public function create(#[MapRequestPayload(validationGroups:['create'])] EntityDto $dto): JsonResponse
    {
        $author = $this->builder->build($dto);
        $this->entityManager->create($author);

        return $this->json($this->createResponse(sprintf("%s was created", $author->getName())));
    }

    #[Route('/get', methods: ['GET'])]
    #[OAT\QueryParameter(name: "name[]",
        description: "Filters applied for the authors. Filtering only by names. If any of the names fails validation the whole request is terminated and an exception is thrown",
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
        description: "Array of 20 authors by default unless limit is set, paginated or would return an empty array if the page doesn't exist",
    )]
    public function getAll(#[MapQueryString(validationGroups: ['get'])] EntityFilterDto $queryDto,): JsonResponse
    {
        $authors = empty($queryDto->getName()) ?
            $this->repository->fetchAll($queryDto->isAvailable()) :
            $this->repository->fetchEntitiesByFilter($queryDto->getName());

        if($queryDto->getPage() > $authors->getNbPages())
        {
            return $this->json($this->repository->getEmptyArray());
        }

        $authors->setCurrentPage($queryDto->getPage());
        $authors->setMaxPerPage($queryDto->getLimit());

        return $this->json($authors);
    }

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 400,
        description: "Bad Request, something went wrong",
    )]
    #[OAT\Response(response: 404,
        description: "Author not found",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the author that matches the id",
    )]
    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(Author $author): JsonResponse {
        return $this->json($author);
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'Author Name'}", summary: 'The new author name')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "Author not found",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the author that matches the id",
    )]
    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        #[MapRequestPayload(validationGroups:['update'])] EntityDto $dto,
        Author $author): JsonResponse
    {
        $authorName = $author->getName();
        $this->entityManager->update($this->builder->updateAuthor($author, $dto));
        return $this->json($this->createResponse(sprintf("Updated from %s to %s", $authorName, $author->getName())));
    }

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "Author not found",
    )]
    #[OAT\Response(response: 200,
        description: "A message with the name of the author that was successfully deleted",
    )]
    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(Author $author): JsonResponse
    {
        $this->entityManager->delete($author, true);

        return $this->json($this->createResponse(sprintf("%s author was deleted successfully", $author->getName())));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'id' : 'Author id'}", summary: 'The id of the authors we want to delete')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the amount of author entities were sent for deletion",
    )]
    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        #[MapRequestPayload(validationGroups:['delete'], type: EntityDto::class)] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach ($dtos as $index => $dto)
        {
            $bus->dispatch(new DeleteAuthorMessage($dto));
        }

        return $this->json(sprintf("%s entities sent to be deleted", count($dtos)));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class),
        examples: [new OAT\Examples(example:'name', value: "{
            'id' : 'Author Id',
            'name' : 'Author Name'
            }", summary: 'The id and the name of the author that we want to update')]))]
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
            $bus->dispatch(new UpdateAuthorMessage($dto));
        }

        return $this->json($this->createResponse(sprintf("%s entities were sent for update", count($dtos))));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: EntityDto::class), examples: [new OAT\Examples(example:'name', value: "{'name' : 'Author Name'}", summary: 'The name of the author to be inserted')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the amount of author entities were sent for creation",
    )]
    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        #[MapRequestPayload(type: EntityDto::class, validationGroups: ['create'])] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach($dtos as $index => $dto)
        {
            $bus->dispatch(new CreateAuthorMessage($dto));
        }

        return $this->json($this->createResponse(sprintf("%s entities were sent to be created", count($dtos))));
    }

    public function createResponse(string $responseString): array
    {
        return ['Response' => $responseString];
    }
}
