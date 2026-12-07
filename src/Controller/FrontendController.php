<?php

namespace App\Controller;

use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FrontendController extends AbstractController
{
    #[Route('/', name: 'app_homepage')]
    public function index(
        BookRepository $bookRepository,
        Request $request,
    ): Response {
        $books = $bookRepository->fetchAll();
        $books->setMaxPerPage(6);
        $books->setCurrentPage($request->query->get('page', 1));

        return $this->render('frontend/index.html.twig', [
            'books' => $books,
        ]);
    }

    #[Route('/authors', name: 'app_authors')]
    public function navAuthors(
        AuthorRepository $authorRepository,
        Request $request,
    ): Response
    {
        $authors = $authorRepository->fetchAll();
        $authors->setMaxPerPage(6);
        $authors->setCurrentPage($request->query->get('page', 1));

        return $this->render('frontend/authors.html.twig', [
            'authors' => $authors
        ]);
    }
}
