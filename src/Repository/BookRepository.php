<?php

namespace App\Repository;

use App\Dto\API\Filters\BookFilterDto;
use App\Dto\FiltersDTO;
use App\Entity\Book;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Gedmo\Exception\FeatureNotImplementedException;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Pagerfanta\Adapter\ArrayAdapter;
use App\Enum\BookStatus;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    public function fetchAll(bool $fetchAvailable = false): Pagerfanta
    {
        $query = $this->createQueryBuilder('b');

        if($fetchAvailable)
        {
            $query->andWhere('b.status = :status_available')
            ->setParameter('status_available', BookStatus::Available->value);
        }

        $query->andWhere('b.status != :status_deleted')
              ->setParameter('status_deleted', BookStatus::Deleted->value)
              ->orderBy('b.id', 'ASC')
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
        ->innerJoin('b.language', 'languages')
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
            ->andWhere('b.status = ' . BookStatus::Available->value)
            ->andWhere('a.deleted = false')
            ->setParameter('name', $author)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailableByPublisher(string $publisher): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->innerJoin('b.publisher', 'p')
            ->where('p.name = :name')
            ->andWhere('b.status = ' . BookStatus::Available->value)
            ->andWhere('p.deleted = false')
            ->setParameter('name', $publisher)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailableByLanguage(string $language): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->innerJoin('b.language', 'languages')
            ->where('languages.name = :name')
            ->andWhere('b.status = ' . BookStatus::Available->value)
            ->andWhere('languages.deleted = false')
            ->setParameter('name', $language)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAvailableByGenre(string $genre): Pagerfanta
    {
        $query = $this->createQueryBuilder('b')
            ->innerJoin('b.genre', 'genre')
            ->where('genre.name = :name')
            ->andWhere('b.status = ' . BookStatus::Available->value)
            ->andWhere('genre.deleted = false')
            ->setParameter('name', $genre)
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchByFilters(BookFilterDto $dto, bool $fetchAvailable = false): Pagerfanta
    {
        $query = $this->createQueryBuilder('b');

        if (!empty($dto->getAuthors())) {
            $query
                ->innerJoin('b.author', 'a')
                ->orWhere('a.name IN(:authorFilter)')
                ->setParameter('authorFilter', $dto->getAuthors());
        }

        if (!empty($dto->getGenres())) {
            $query
                ->innerJoin('b.genre', 'g')
                ->orWhere('g.name IN(:genreFilter)')
                ->setParameter('genreFilter', $dto->getGenres());
        }

        if (!empty($dto->getLanguages())) {
            $query
                ->innerJoin('b.language', 'l')
                ->orWhere('l.name IN(:languageFilter)')
                ->setParameter('languageFilter', $dto->getLanguages());
        }

        if (!empty($dto->getPublishers())) {
            $query
                ->innerJoin('b.publisher', 'p')
                ->orWhere('p.name IN(:publisherFilter)')
                ->setParameter('publisherFilter', $dto->getPublishers());
        }

        if($fetchAvailable)
        {
            $query->andWhere('b.status = :status_available')
            ->setParameter('status_available', BookStatus::Available->value);
        }

        $query->andWhere('b.status != :status_deleted')
              ->setParameter('status_deleted', BookStatus::Deleted->value)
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

    public function fetchEntitiesByFilter(array $dtos): ?Pagerfanta
    {
        throw new FeatureNotImplementedException();
        return null;
    }


    public function getEmptyArray(): Pagerfanta
    {
        return new Pagerfanta(new ArrayAdapter([]));
    }
}
