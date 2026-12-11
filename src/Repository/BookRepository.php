<?php

namespace App\Repository;

use App\Dto\FiltersDTO;
use App\Entity\Book;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    public function fetchAll(): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->orderBy('b.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailablePaginated(): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->orderBy('b.id', 'ASC')
            ->where('b.available = true')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllByAuthorPaginated(string $authorName): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->innerJoin('b.author', 'a')
            ->where('a.name = :name')
            ->setParameter('name', $authorName)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllByAuthor(string $author): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.author', 'author')
            ->where('author.name = :name')
            ->setParameter('name', $author)
            ->getQuery()
            ->getResult();
    }

    public function fetchAllByGenre(string $genre): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.genre', 'genre')
            ->where('genre.name = :name')
            ->setParameter('name', $genre)
            ->getQuery()
            ->getResult();
    }

    public function fetchAllByPublisher(string $publisher): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.publisher', 'publisher')
            ->where('publisher.name = :name')
            ->setParameter('name', $publisher)
            ->getQuery()
            ->getResult();
    }

    public function fetchAllByLanguage(string $language): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
        ->innerJoin('b.languages', 'languages')
        ->where('languages.name = :name')
        ->setParameter('name', $language)
        ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllByGenrePaginated(string $genre): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
        ->innerJoin('b.genre', 'genre')
        ->where('genre.name = :name')
        ->setParameter('name', $genre)
        ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllByPublisherPaginated(string $publisher): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
        ->innerJoin('b.publisher', 'publisher')
        ->where('publisher.name = :name')
        ->setParameter('name', $publisher)
        ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailableByAuthor(string $author): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->innerJoin('b.author', 'a')
            ->where('a.name = :name')
            ->andWhere('b.available = true')
            ->setParameter('name', $author)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailableByPublisher(string $publisher): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->innerJoin('b.publisher', 'p')
            ->where('p.name = :name')
            ->andWhere('b.available = true')
            ->setParameter('name', $publisher)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailableByLanguage(string $language): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->innerJoin('b.languages', 'languages')
            ->where('languages.name = :name')
            ->andWhere('b.available = true')
            ->setParameter('name', $language)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailableByGenre(string $genre): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->innerJoin('b.genre', 'genre')
            ->where('genre.name = :name')
            ->andWhere('b.available = true')
            ->setParameter('name', $genre)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailableByFilters(FiltersDTO $dto): Pagerfanta
    {
        $query = $this->createQueryBuilder('b');

        if (!empty($dto->authors)) {
            $query
                ->innerJoin('b.author', 'a')
                ->andWhere('a.name IN(:authorFilter)')
                ->setParameter('authorFilter', $dto->authors);
        }

        if (!empty($dto->genres)) {
            $query
                ->innerJoin('b.genre', 'g')
                ->andWhere('g.name IN(:genreFilter)')
                ->setParameter('genreFilter', $dto->genres);
        }

        if (!empty($dto->languages)) {
            $query
                ->innerJoin('b.languages', 'l')
                ->andWhere('l.name IN(:languageFilter)')
                ->setParameter('languageFilter', $dto->languages);
        }

        if (!empty($dto->publishers)) {
            $query
                ->innerJoin('b.publisher', 'p')
                ->andWhere('p.name IN(:publisherFilter)')
                ->setParameter('publisherFilter', $dto->publishers);
        }

        $query
            ->andWhere('b.available = true')
            ->orderBy('b.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllByFilters(FiltersDTO $dto): Pagerfanta
    {
        $query = $this->createQueryBuilder('b');

        if (!empty($dto->authors)) {
            $query
                ->innerJoin('b.author', 'a')
                ->andWhere('a.name IN(:authorFilter)')
                ->setParameter('authorFilter', $dto->authors);
        }

        if (!empty($dto->genres)) {
            $query
                ->innerJoin('b.genre', 'g')
                ->andWhere('g.name IN(:genreFilter)')
                ->setParameter('genreFilter', $dto->genres);
        }

        if (!empty($dto->languages)) {
            $query
                ->innerJoin('b.languages', 'l')
                ->andWhere('l.name IN(:languageFilter)')
                ->setParameter('languageFilter', $dto->languages);
        }

        if (!empty($dto->publishers)) {
            $query
                ->innerJoin('b.publisher', 'p')
                ->andWhere('p.name IN(:publisherFilter)')
                ->setParameter('publisherFilter', $dto->publishers);
        }

        $query
            ->orderBy('b.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    /**
     * @return Book[] Returns an array of Book objects
     */
    public function fetchAvailable(): array
    {
        return $this->createQueryBuilder('b')
            ->orderBy('b.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function fetchAllFiltered(FiltersDTO $dto): array
    {
        return [];
    }
}
