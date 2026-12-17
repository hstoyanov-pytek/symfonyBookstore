<?php

namespace App\Repository;

use App\Dto\FiltersDTO;
use App\Entity\Genres;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;

/**
 * @extends ServiceEntityRepository<Genres>
 */
class GenresRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Genres::class);
    }

    public function fetchAll(): Pagerfanta
    {
        $query = $this->createQueryBuilder('genres')
            ->orderBy('genres.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }
    /**
     * @return Genres[] Returns an array of Languages objects
     */
    public function fetchAvailable(): array
    {
        return $this->createQueryBuilder('genres')
            ->orderBy('genres.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function fetchAvailablePaginated(): Pagerfanta
    {
        $query = $this->createQueryBuilder('genres')
            ->orderBy('genres.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllFiltered(FiltersDTO $dto): array
    {
        if (empty($dto->getGenres())) {
            return [];
        }

        return $this->createQueryBuilder('g')
            ->where('g.deleted != true')
            ->andWhere('g.name IN(:filter)')
            ->setParameter('filter', $dto->getGenres())
            ->orderBy('g.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findOneById(int $id): ?Genres
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function existsById(int $id): bool
    {
        return 0 < $this->createQueryBuilder('g')
            ->select('COUNT(g.id)')
            ->andWhere('g.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
