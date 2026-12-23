<?php

declare(strict_types=1);

namespace App\Controller\API;

use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OAT;
use OpenApi\Spec as OA;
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
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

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
    #[OAT\Response(
        response: 200,
        description: "Successfully created Author Entity",
        headers: [new OAT\Header(header: 'x-authToken', description: "Identity token", schema: new OAT\Schema(type: OA\Type::String->value))],
        )]
    #[OAT\Response(
        response: 401,
        description: "Unauthorized/Unauthenticated",
        headers: [new OAT\Header(header: 'x-authToken', description: "Identity token", schema: new OAT\Schema(type: OA\Type::String->value))],
        )]
    #[Route('/create', methods: ['POST'])]
    public function create(
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);

        $dto = $this->deserialize($request->getContent(), EntityDto::class);
        $this->validateDto($dto, ['create']);

        $author = $this->builder->build($dto);

        $this->entityManager->create($author);

        $result = $this->serialize(
            $this->createResponse(sprintf("%s was created", $author->getName())),
            'json');

        return JsonResponse::fromJsonString($result);
    }

    #[Route('/get', methods: ['GET'])]
    #[OAT\QueryParameter(
        description: "Filters applied for the authors. Filtering only by names. If any of the names fails validation the whole request is terminated and an exception is thrown",
        name: "name[]"
    )]
    #[OAT\QueryParameter(
        description: "Paging for the results returned from the query",
        name: "page"
    )]
    #[OAT\QueryParameter(
        description: "Amount of results per query",
        name: "limit"
    )]
    #[OAT\Response(
        response: 401,
        description: "Unauthorized",
    )]
    #[OAT\Response(
        response: 400,
        description: "Bad Request",
    )]
    #[OAT\Response(
        response: 200,
        description: "Array of 20 authors by default unless limit is set, paginated or would return an empty array if the page doesn't exist",
    )]
    public function getAll(
        #[MapQueryString(
            validationGroups: ['get']
        )] EntityFilterDto $queryDto,
    ): JsonResponse {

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

    #[OAT\Response(
        response: 401,
        description: "Unauthorized",
    )]
    #[OAT\Response(
        response: 400,
        description: "Bad Request",
    )]
    #[OAT\Response(
        response: 404,
        description: "Author not found",
    )]
    #[OAT\Response(
        response: 200,
        description: "Returns the author that matches the id",
    )]
    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(
        Author $author,
    ): JsonResponse {
            $jsonContent = $this->serialize($author, "json");

        return JsonResponse::fromJsonString($jsonContent);
    }

    // #[OAT\Response(
    //     response: 401,
    //     description: "Unauthorized",
    //     headers: [new OAT\Header(header: 'x-authToken', description: "Identity token", schema: new OAT\Schema(type: OA\Type::String->value))],
    // )]
    // #[OAT\Response(
    //     response: 400,
    //     description: "Bad Request",
    //     headers: [new OAT\Header(header: 'x-authToken', description: "Identity token", schema: new OAT\Schema(type: OA\Type::String->value))],
    // )]
    // #[OAT\Response(
    //     response: 404,
    //     description: "Author not found",
    //     headers: [new OAT\Header(header: 'x-authToken', description: "Identity token", schema: new OAT\Schema(type: OA\Type::String->value))],
    // )]
    // #[OAT\Response(
    //     response: 200,
    //     description: "Returns the author that matches the id",
    //     headers: [new OAT\Header(header: 'x-authToken', description: "Identity token", schema: new OAT\Schema(type: OA\Type::String->value))],
    // )]
    #[Route('/update/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        Author $author,
        Request $request,
    ): JsonResponse {
        $this->validateRequest($request);
        $authorName = $author->getName();

        $dto = $this->deserialize($request->getContent(), EntityDto::class);

        $this->validateDto($dto, ['update']);

        $this->entityManager->update($this->builder->updateAuthor($author, $dto));

        return $this->json($this->createResponse(sprintf("Updated from %s to %s", $authorName, $author->getName())));
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(
        Author $author,
    ): JsonResponse {
        $this->entityManager->delete($author, true);

        return $this->json($this->createResponse(sprintf("%s author was deleted successfully", $author->getName())));
    }

    #[Route('/delete', methods: ['DELETE'])]
    public function deleteBulk(
        Request $request,
        MessageBusInterface $bus,
    ): JsonResponse {
        $this->validateRequest($request);

        $content = $this->deserialize($request->getContent(), EntityDto::class . '[]');

        foreach ($content as $index => $dto)
        {
            $bus->dispatch(new DeleteAuthorMessage($dto));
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

        $content = $this->deserialize($request->getContent(), EntityDto::class . '[]');
        foreach ($content as $index => $dto) {
            $bus->dispatch(new UpdateAuthorMessage($dto));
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

        $content = $this->deserialize($request->getContent(), EntityDto::class . '[]');
        foreach($content as $index => $dto)
        {
            $bus->dispatch(new CreateAuthorMessage($dto));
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
