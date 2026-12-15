<?php

namespace App\Repository;

use App\Dto\FiltersDTO;
use App\Entity\Author;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;

/**
 * @extends ServiceEntityRepository<Author>
 */
class AuthorRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Author::class);
    }

    public function fetchAll(): Pagerfanta
    {
        $query = $this->createQueryBuilder('author')
            ->orderBy('author.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    /**
     * @return Author[] Returns an array of Author objects
     */
    public function fetchAvailable(): array
    {
        return $this->createQueryBuilder('author')
            ->orderBy('author.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function fetchAvailablePaginated(): Pagerfanta
    {
        $query = $this->createQueryBuilder('author')
            ->orderBy('author.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllFiltered(FiltersDTO $dto): array
    {
        if (empty($dto->authors)) {
            return [];
        }

        return $this->createQueryBuilder('a')
                ->where('a.deleted != true')
                ->andWhere('a.name IN(:filter)')
                ->setParameter('filter', $dto->authors)
                ->orderBy('a.id', 'ASC')
                ->getQuery()
                ->getResult();
    }

    public function findOneById(int $id): ?Author
    {
        return $this->createQueryBuilder('a')
            ->andWhere('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function fetchByIds(array $ids): array
    {
        if (empty($ids)) {
             return [];
        }

        return $this->createQueryBuilder('a')
                ->andWhere('a.id = IN(:id)')
                ->setParameter("id", $ids)
                ->getQuery()
                ->getResult();
    }
}
