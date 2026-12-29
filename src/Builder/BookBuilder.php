<?php

namespace App\Builder;

use App\Dto\API\BookDto;
use App\Entity\Book;
use App\Repository\AuthorRepository;
use App\Repository\GenreRepository;
use App\Repository\LanguageRepository;
use App\Repository\PublisherRepository;
use App\Serializer\BookDenormalizer;
use App\Traits\SerializerTrait;

class BookBuilder
{
    public function __construct(
        private readonly BookDenormalizer $denormalizer,
        private AuthorRepository $authorRepository,
        private LanguageRepository $languageRepository,
        private GenreRepository $genreRepository,
        private PublisherRepository $publisherRepository,
    )
    {

    }
    public function build(array $dtoArray): Book
    {
        $dto = $this->denormalizer->denormalize($dtoArray, BookDto::class);

        $book = new Book();

        if(null !== $dto->getAuthor())
        {
            $author = $this->authorRepository->findOneById($dto->getAuthor());
            $book->setAuthor($author);
        }
        if(null !== $dto->getGenre())
        {
            $genre = $this->genreRepository->findOneById($dto->getGenre());
            $book->setGenre($genre);
        }
        if(null !== $dto->getLanguage())
        {
            foreach($dto->getLanguage() as $lang)
            {
                $language = $this->languageRepository->findOneById($lang);
                $book->addLanguage($language);
            }
        }
        if(null !== $dto->getPublisher())
        {
            $publisher = $this->publisherRepository->findOneById($dto->getPublisher());
            $book->setPublisher($publisher);
        }
        if(null !== $dto->getDeleted())
        {
            $book->setDeleted($dto->getDeleted());
        }
        if(null !== $dto->getTitle())
        {
            $book->setTitle($dto->getTitle());
        }
        if(null !== $dto->getDatePublished())
        {
            $book->setDatePublished($dto->getDatePublished());
        }
        if(null !== $dto->isAvailable())
        {
            $book->setAvailable($dto->isAvailable());
        }
        if(null !== $dto->getCoverPath())
        {
            $book->setCoverPath($dto->getCoverPath());
        }

        return $book;
    }

    public function updateBook(Book $entity, array $dtoArray) : Book
    {
        $dto = $this->denormalizer->denormalize($dtoArray, BookDto::class);

        if($dto->getDeleted())
        {
            $entity->setDeleted($dto->getDeleted());
        }

        if($dto->getTitle())
        {
            $entity->setTitle($dto->getTitle());
        }

        if($dto->getDatePublished())
        {
            $entity->setDatePublished($dto->getDatePublished());
        }

        if($dto->getCoverPath())
        {
            $entity->setCoverPath($dto->getCoverPath());
        }

        if($dto->isAvailable())
        {
            $entity->setAvailable($dto->isAvailable());
        }

        if(null !== $dto->getAuthor())
        {
            $author = $this->authorRepository->findOneById($dto->getAuthor());
            $entity->setAuthor($author);
        }
        if(null !== $dto->getGenre())
        {
            $genre = $this->genreRepository->findOneById($dto->getGenre());
            $entity->setGenre($genre);
        }
        if(null !== $dto->getLanguage())
        {
            foreach($dto->getLanguage() as $lang)
            {
                $language = $this->languageRepository->findOneById($lang);
                $entity->addLanguage($language);
            }
        }
        if(null !== $dto->getPublisher())
        {
            $publisher = $this->publisherRepository->findOneById($dto->getPublisher());
            $entity->setPublisher($publisher);
        }

        return $entity;
    }
}
