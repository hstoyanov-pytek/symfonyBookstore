<?php

namespace App\Controller;

use App\Enum\Genres;
use App\Enum\Languages;
use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use App\Repository\PublisherRepository;
use Pagerfanta\Adapter\ArrayAdapter;
use Pagerfanta\Pagerfanta;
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
    #[Route('/genres', name: 'app_genres')]
    public function navGenres(
        Request $request,
    ): Response
    {
        $genresArray =  array_column(Genres::cases(), 'value');
        $genresPF = new Pagerfanta(new ArrayAdapter($genresArray));
        $genresPF->setMaxPerPage(6);
        $genresPF->setCurrentPage($request->query->get('page', 1));

        return $this->render('frontend/genres.html.twig', [
            'genres' => $genresPF
        ]);
    }

    #[Route('/publishers', name: 'app_publishers')]
    public function navPublishers(
        PublisherRepository $publisherRepository,
        Request $request,
    ): Response
    {
        $publishers = $publisherRepository->fetchAll();
        $publishers->setMaxPerPage(6);
        $publishers->setCurrentPage($request->query->get('page', 1));

        return $this->render('frontend/publishers.html.twig', [
            'publishers' => $publishers
        ]);
    }
    #[Route('/languages', name: 'app_languages')]
    public function navLanguages(
        Request $request,
    ): Response
    {
        $languagesArray = array_column(Languages::cases(), 'value');
        $languagesPF = new Pagerfanta(new ArrayAdapter($languagesArray));
        $languagesPF->setMaxPerPage(6);
        $languagesPF->setCurrentPage($request->query->get('page', 1));

        return $this->render('frontend/languages.html.twig', [
            'languages' => $languagesPF
        ]);
    }
}
