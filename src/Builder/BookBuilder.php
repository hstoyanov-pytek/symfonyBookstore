<?php

namespace App\Builder;

use App\Dto\API\BookDto;
use App\Entity\Book;
use App\Repository\AuthorRepository;
use App\Repository\GenreRepository;
use App\Repository\LanguageRepository;
use App\Repository\PublisherRepository;

class BookBuilder
{
    public function __construct(
        private AuthorRepository $authorRepository,
        private LanguageRepository $languageRepository,
        private GenreRepository $genreRepository,
        private PublisherRepository $publisherRepository,
    )
    {

    }

    public function build(BookDto $dto): Book
    {
        $book = new Book();

        if($dto->getDeleted())
        {
            $book->setDeleted($dto->getDeleted());
        }

        if($dto->getCoverPath())
        {
            $book->setCoverPath($dto->getCoverPath());
        }

        if($dto->isAvailable())
        {
            $book->setAvailable($dto->isAvailable());
        }

        $book->setTitle($dto->getTitle());
        $book->setDatePublished($dto->getDatePublished());

        $author = $this->authorRepository->findOneById($dto->getAuthor());
        $book->setAuthor($author);

        $genre = $this->genreRepository->findOneById($dto->getGenre());
        $book->setGenre($genre);

        foreach($dto->getLanguage() as $lang)
        {
            $language = $this->languageRepository->findOneById($lang);
            $book->addLanguage($language);
        }

        $publisher = $this->publisherRepository->findOneById($dto->getPublisher());
        $book->setPublisher($publisher);

        return $book;
    }
    public function updateBook(Book $entity, BookDto $dto) : Book
    {
        if($dto->getDeleted())
        {
            $entity->setDeleted($dto->getDeleted());
        }

        if($dto->getCoverPath())
        {
            $entity->setCoverPath($dto->getCoverPath());
        }

        if($dto->isAvailable())
        {
            $entity->setAvailable($dto->isAvailable());
        }

        $entity->setTitle($dto->getTitle());
        $entity->setDatePublished($dto->getDatePublished());

        $author = $this->authorRepository->findOneById($dto->getAuthor());
        $entity->setAuthor($author);

        $genre = $this->genreRepository->findOneById($dto->getGenre());
        $entity->setGenre($genre);

        foreach($dto->getLanguage() as $lang)
        {
            $language = $this->languageRepository->findOneById($lang);
            $entity->addLanguage($language);
        }

        $publisher = $this->publisherRepository->findOneById($dto->getPublisher());
        $entity->setPublisher($publisher);

        return $entity;
    }
}
