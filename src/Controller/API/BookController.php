<?php

namespace App\Controller\API;

use App\Entity\Book;
use App\Repository\BookRepository;
use App\Traits\SerializerTrait;
use App\Traits\ValidatorTrait;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;

#[Route('/api/v1/books', name: 'api_books')]
class BookController extends AbstractController
{
    use ValidatorTrait, SerializerTrait;

    public function __construct(
        private BookRepository $repository,
    )
    {

    }

    #[Route('/get/{id}', methods: ['GET'])]
    public function getById(Book $book): JsonResponse
    {
        return $this->json($book);
    }


}
