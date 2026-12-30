<?php

namespace App\Controller\API;

use App\Builder\BookBuilder;
use App\Dto\API\BookDto;
use App\Dto\API\Filters\BookFilterDto;
use App\Entity\Book;
use App\EntityManager\BookEntityManager;
use App\Message\API\CreateBookMessage;
use App\Message\API\DeleteBookMessage;
use App\Message\API\UpdateBookMessage;
use App\Repository\BookRepository;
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
#[Route('/api/v1/books', name: 'api_book')]
class BookController extends AbstractController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private BookRepository $repository,
        private BookEntityManager $entityManager,
        private BookBuilder $builder,
    )
    {}

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 400,
        description: "Bad Request, something went wrong",
    )]
    #[OAT\Response(response: 404,
        description: "Book not found",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the book that matches the id",
    )]
    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(Book $book): JsonResponse
    {
        return $this->json($book);
    }

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "Book not found",
    )]
    #[OAT\Response(response: 200,
        description: "Deleted successfully",
    )]
    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(Book $book): JsonResponse
    {
        $this->entityManager->delete($book, true);

        return $this->json($this->createResponse("Deleted successfully"));
    }

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "Book not found",
    )]
    #[OAT\Response(response: 200,
        description: "Disabled successfully",
    )]
    #[Route('/disable/{id}', methods: ['UPDATE', 'PUT'])]
    public function disable(Book $book): JsonResponse
    {
        $this->entityManager->disable($book);

        return $this->json($this->createResponse(sprintf("%s was disabled successfully", $book->getTitle())));
    }
    #[OAT\RequestBody(required: true, content:
            new OAT\JsonContent(
                ref: new Model(type: BookDto::class),
                examples: [
                    new OAT\Examples(
                        example:'Create book',
                        value:'
                        {
                        "title" : "{title}",
                        "datePublished" : "{dateTime}",
                        "status" : "{Available/Unavailable/Deleted}",
                        "author" : "{authorId}",
                        "language" : ["{lanuageId}", "{languageId}"],
                        "publisher" : "{publisherId}",
                        "genre" : "{genreId}"
                        }',
                        summary: 'Properties that are necessary for the book to be created')]))]
    #[OAT\Response(response: 200,
        description: "Book was created",
        )]
    #[OAT\Response(response: 401,
        description: "Unauthorized/Unauthenticated",
        )]
    #[OAT\Response(response: 422,
        description: "status: This value was of an unexpected type. Valid options are: Available, Unavailable, Deleted",
    )]
    #[Route('/create', methods:['POST'])]
    public function create(#[MapRequestPayload(validationGroups: ['create'])] BookDto $dto): JsonResponse
    {
        $book = $this->builder->build($dto);

        $this->entityManager->create($book);

        return $this->json($this->createResponse(sprintf("Book was created")));
    }

    #[OAT\RequestBody(required: true, content:
            new OAT\JsonContent(
                ref: new Model(type: BookDto::class),
                examples: [
                    new OAT\Examples(
                        example:'Update book',
                        value:'
                        "title" : "{title}",
                        "datePublished" : "{dateTime}",
                        "status" : "{Available/Unavailable/Deleted}",
                        "author" : "{authorId}",
                        "language" : ["{lanuageId}", "{languageId}"],
                        "publisher" : "{publisherId}",
                        "genre" : "{genreId}"
                        ',
                        summary: 'Properties that are necessary for the book to be updated')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 404,
        description: "Book not found",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Updated book with {id}",
    )]
    #[Route('/update/{id}', methods:['PUT', 'PATCH'])]
    public function update(
    #[MapRequestPayload(validationGroups:['update'])] BookDto $dto,
    Book $book) :JsonResponse
    {
        $this->entityManager->update($this->builder->updateBook($book, $dto));
        return $this->json($this->createResponse(sprintf("Updated Book %s", $book->getId())));
    }

    #[OAT\QueryParameter(name: "authors[]",
        description: "Filters applied for the authors. Filtering only by names. If any of the names fails validation the whole request is terminated and an exception is thrown",
    )]
    #[OAT\QueryParameter(name: "genres[]",
        description: "Filters applied for the genres. Filtering only by names. If any of the names fails validation the whole request is terminated and an exception is thrown",
    )]
    #[OAT\QueryParameter(name: "publishers[]",
        description: "Filters applied for the publishers. Filtering only by names. If any of the names fails validation the whole request is terminated and an exception is thrown",
    )]
    #[OAT\QueryParameter(name: "languages[]",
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
        description: "Array of 6 books by default unless limit is set, paginated or would return an empty array if the page doesn't exist",
    )]
    #[Route('/get', methods:['GET'])]
    public function getAll(#[MapQueryString(validationGroups: ['get'])] BookFilterDto $dto) : JsonResponse
    {
       $books = $dto->areFiltersEmpty() ?
                $this->repository->fetchAll() :
                $this->repository->fetchByFilters($dto);

       if($dto->getPage() > $books->getNbPages())
       {
           return $this->json($this->repository->getEmptyArray());
       }

       $books->setCurrentPage($dto->getPage());
       $books->setMaxPerPage($dto->getLimit());

       return $this->json($books);
    }

    #[OAT\RequestBody(required: true, content:
            new OAT\JsonContent(
                ref: new Model(type: BookDto::class),
                examples: [
                    new OAT\Examples(
                        example:'Create book',
                        value:'
                        [{
                        "title" : "{title}",
                        "datePublished" : "{dateTime}",
                        "status" : "{Available/Unavailable/Deleted}",
                        "author" : "{authorId}",
                        "language" : ["{lanuageId}", "{languageId}"],
                        "publisher" : "{publisherId}",
                        "genre" : "{genreId}"
                        }]',
                        summary: 'Properties that are necessary for the book to be created')]))]

    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 415, description: "Unsupported/invalid format of the data")]
    #[OAT\Response(response: 422,
        description: "Validation failed"
    )]
    #[OAT\Response(response: 200,
        description: "Returns the amount of books entities were sent for creation",
    )]
    #[Route('/create_bulk', methods: ['POST'])]
    public function createBulk(
        #[MapRequestPayload(type: BookDto::class, validationGroups: ['create'])] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach($dtos as $index => $dto)
        {
            $bus->dispatch(new CreateBookMessage($dto));
        }

        return $this->json($this->createResponse(sprintf("%s books were sent to be created", count($dtos))));
    }

    #[OAT\RequestBody(required: true, content:
                new OAT\JsonContent(
                    ref: new Model(type: BookDto::class),
                    examples: [
                        new OAT\Examples(
                            example:'Create book',
                            value:'
                            [{"title" : "{title}",
                            "datePublished" : "{dateTime}",
                            "status" : "{Available/Unavailable/Deleted}",
                            "author" : "{authorId}",
                            "language" : ["{lanuageId}", "{languageId}"],
                            "publisher" : "{publisherId}",
                            "genre" : "{genreId}"
                            }]',
                            summary: 'Properties that are necessary for the book to be updated')]))]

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
        #[MapRequestPayload(type: BookDto::class, validationGroups: ['update'])] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach ($dtos as $index => $dto) {
            $bus->dispatch(new UpdateBookMessage($dto));
        }

        return $this->json($this->createResponse(sprintf("%s books were sent for update", count($dtos))));
    }

    #[OAT\RequestBody(required: true, content: new OAT\JsonContent(ref: new Model(type: BookDto::class), examples: [new OAT\Examples(example:'name', value: "[{'id' : 'bookID'},{'id' : 'bookID'}]", summary: 'The id of the books we want to delete')]))]
    #[OAT\Response(response: 401,
        description: "Unauthorized, when the x-authToken header is missing",
    )]
    #[OAT\Response(response: 200,
        description: "Returns the amount of book entities were sent for deletion",
    )]
    public function deleteBulk(
        #[MapRequestPayload(type: BookDto::class)] array $dtos,
        MessageBusInterface $bus): JsonResponse
    {
        foreach ($dtos as $index => $dto)
        {
            $bus->dispatch(new DeleteBookMessage($dto));
        }

        return $this->json(sprintf("%s books sent to be deleted", count($dtos)));
    }


    public function createResponse(string $responseString): array
    {
        return ['Response' => $responseString];
    }
}
