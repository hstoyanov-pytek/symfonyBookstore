<?php

namespace App\Controller;

use App\Builder\BasketItemBuilder;
use App\Builder\OrderItemBuilder;
use App\Dto\FiltersDTO;
use App\Entity\Order;
use App\Form\FiltersType;
use App\Repository\AuthorRepository;
use App\Repository\BookRepository;
use App\Repository\GenreRepository;
use App\Repository\LanguageRepository;
use App\Repository\PublisherRepository;
use App\Service\Basket;
use Pagerfanta\Pagerfanta;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FrontendController extends AbstractController
{
    public function __construct(
        private readonly BookRepository $bookRepository,
        private readonly AuthorRepository $authorRepository,
        private readonly GenreRepository $genresRepository,
        private readonly PublisherRepository $publisherRepository,
        private readonly LanguageRepository $languagesRepository,
    )
    {

    }

    #[Route('/', name: 'app_homepage')]
    public function index(
        Request $request,
    ): Response {

        $books = null;
        if(!empty($request->query->all()))
        {
            $filters = $request->query->all()['filters'];
            $filtersDTO = new FiltersDTO()->fromArray($filters);

            // dd($filtersDTO);
            $books = $this->isGranted('ROLE_EDITOR') ?
                $this->bookRepository->fetchByFilters(dto: $filtersDTO, fetchAvailable: true) :
                $this->bookRepository->fetchByFilters(dto: $filtersDTO);
        }
        else
        {
            $books = $this->isGranted('ROLE_EDITOR') ?
                $this->bookRepository->fetchAll():
                $this->bookRepository->fetchAll(fetchAvailable: true);
        }

        return $this->showBooks($books, $request);
    }

    #[Route('/authors', name: 'app_authors')]
    public function navAuthors(
        AuthorRepository $authorRepository,
        Request $request,
    ): Response
    {
        $author = $request->query->get('author');
        if(!empty($author))
        {
            $books = $this->isGranted('ROLE_EDITOR') ?
                $this->bookRepository->fetchAllByAuthorPaginated($author) :
                $this->bookRepository->fetchAvailableByAuthor($author)
            ;

            return $this->showBooks($books, $request);
        }

        $authors = $authorRepository->fetchAll();
        $authors->setMaxPerPage(6);
        $authors->setCurrentPage((int)$request->query->get('page', 1));
        $form = $this->createForm(FiltersType::class, []);
        return $this->render('frontend/authors.html.twig', [
            'authors' => $authors,
            'form' => $form
        ]);
    }
    #[Route('/genres', name: 'app_genres')]
    public function navGenres(
        GenreRepository $genreRepository,
        Request $request,
    ): Response
    {
        $genre = $request->query->get('genre');
        if(!empty($genre))
        {
            $books = $this->isGranted('ROLE_EDITOR') ?
                $this->bookRepository->fetchAllByGenrePaginated($genre) :
                $this->bookRepository->fetchAvailableByGenre($genre)
            ;
            return $this->showBooks($books, $request);
        }

        $genres = $genreRepository->fetchAll();
        $genres->setMaxPerPage(6);
        $genres->setCurrentPage((int)$request->query->get('page', 1));
        $form = $this->createForm(FiltersType::class, []);
        return $this->render('frontend/genres.html.twig', [
            'genres' => $genres,
            'form' => $form
        ]);
    }

    #[Route('/publishers', name: 'app_publishers')]
    public function navPublishers(
        PublisherRepository $publisherRepository,
        Request $request,
    ): Response
    {
        $publisher = $request->query->get('publisher');
        if(!empty($publisher))
        {
            $books = $this->isGranted('ROLE_EDITOR') ?
                $this->bookRepository->fetchAllByPublisherPaginated($publisher) :
                $this->bookRepository->fetchAvailableByPublisher($publisher)
            ;
            return $this->showBooks($books, $request);
        }
        $publishers = $publisherRepository->fetchAll();
        $publishers->setMaxPerPage(6);
        $publishers->setCurrentPage((int)$request->query->get('page', 1));
        $form = $this->createForm(FiltersType::class, []);
        return $this->render('frontend/publishers.html.twig', [
            'publishers' => $publishers,
            'form' => $form
        ]);
    }
    #[Route('/languages', name: 'app_languages')]
    public function navLanguages(
        LanguageRepository $languageRepository,
        Request $request,
    ): Response
    {
        $language = $request->query->get('language');
        if(!empty($language))
        {
            $books = $this->isGranted('ROLE_EDITOR') ?
                $this->bookRepository->fetchAllByLanguage($language) :
                $this->bookRepository->fetchAvailableByLanguage($language)
            ;

            return $this->showBooks($books, $request);
        }

        $languages = $languageRepository->fetchAll();
        $languages->setMaxPerPage(6);
        $languages->setCurrentPage((int)$request->query->get('page', 1));

        return $this->render('frontend/languages.html.twig', [
            'languages' => $languages,
            'form' => $form
        ]);
    }

    private function showBooks(
        Pagerfanta $pagerfanta,
        Request $request,
    ) : Response
    {
        $pagerfanta->setMaxPerPage(6);
        $pagerfanta->setCurrentPage((int)$request->query->get('page', 1));

        return $this->render('frontend/index.html.twig', [
            'books' => $pagerfanta,
            'form' => $this->getForm($request)
        ]);
    }

    private function getForm(Request $request) : FormInterface
    {
        $queryArray = $request->query->all();
        $dto = new FiltersDTO();

        if(!empty($queryArray))
        {
            $dto = $dto->fromArray($queryArray['filters']);

            $filteredAuthors = $this->authorRepository->fetchAllFiltered($dto);
            $filteredGenres = $this->genresRepository->fetchAllFiltered($dto);
            $filteredLanguages = $this->languagesRepository->fetchAllFiltered($dto);
            $filteredPublishers = $this->publisherRepository->fetchAllFiltered($dto);

            return $this->createForm(FiltersType::class, null, [
                'data' => [
                    'filteredAuthors' => $filteredAuthors,
                    'filteredPublishers' => $filteredPublishers,
                    'filteredLanguages' => $filteredLanguages,
                    'filteredGenres' => $filteredGenres,
                ]
            ]);
        }
        return $this->createForm(FiltersType::class, null, [
            'data' => [
                'filteredAuthors' => [],
                'filteredPublishers' => [],
                'filteredLanguages' => [],
                'filteredGenres' => []
            ]
        ]);
    }

    #[Route('/basket', name:'app_basket')]
    public function basket(
        BookRepository $bookRepository,
        Basket $basket
    ): Response
    {
        $basketItems = [];
        if(!empty($basket->getBasket()))
        {
            foreach($basket->getBasket() as $index=> $dto)
            {
                $book = $bookRepository->findOneById($dto->getBookId());
                $basketItems[] = new BasketItemBuilder()->setBook($book)->build($dto);
            }
        }

        return $this->render('frontend/basket.html.twig', [
            'items' => $basketItems
        ]);
    }
}
