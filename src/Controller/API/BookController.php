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

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(Book $book): JsonResponse
    {
        return $this->json($book);
    }

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function delete(Book $book): JsonResponse
    {
        $this->entityManager->delete($book);

        return $this->json($this->createResponse("Deleted successfully"));
    }

    #[Route('/disable/{id}', methods: ['UPDATE', 'PUT'])]
    public function disable(Book $book): JsonResponse
    {
        $this->entityManager->disable($book);

        return $this->json($this->createResponse(sprintf("%s was disabled successfully", $book->getTitle())));
    }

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

    #[Route('/update/{id}', methods:['PUT', 'PATCH'])]
    public function update(
    #[MapRequestPayload(validationGroups:['update'])] BookDto $dto,
    Book $book) :JsonResponse
    {
        $this->entityManager->update($this->builder->updateBook($book, $dto));
        return $this->json($this->createResponse(sprintf("Updated Book %s", $book->getId())));
    }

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

    public function deleteBulk(
        #[MapRequestPayload(type: BookDto::class, validationGroups:['delete'])] array $dtos,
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
