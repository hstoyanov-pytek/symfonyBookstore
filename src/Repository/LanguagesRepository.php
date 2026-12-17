<?php

namespace App\Repository;

use App\Dto\FiltersDTO;
use App\Entity\Languages;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;

/**
 * @extends ServiceEntityRepository<Languages>
 */
class LanguagesRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Languages::class);
    }

    public function fetchAll(): Pagerfanta
    {
        $query = $this->createQueryBuilder('languages')
        ->orderBy('languages.id', 'ASC')
        ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }
    /**
     * @return Languages[] Returns an array of Languages objects
     */
    public function fetchAvailable(): array
    {
        return $this->createQueryBuilder('languages')
            ->orderBy('languages.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function fetchAvailablePaginated(): Pagerfanta
    {
        $query = $this->createQueryBuilder('languages')
            ->orderBy('languages.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllFiltered(FiltersDTO $dto): array
    {
        if (empty($dto->getLanguages())) {
            return [];
        }

        return $this->createQueryBuilder('l')
            ->andWhere('l.name IN(:filter)')
            ->setParameter('filter', $dto->getLanguages())
            ->orderBy('l.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
    public function findOneById(int $id): ?Languages
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    public function existsById(int $id): bool
    {
        return 0 < $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->andWhere('l.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
