<?php

namespace App\Repository;

use App\Dto\FiltersDTO;
use App\Entity\Publisher;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;

/**
 * @extends ServiceEntityRepository<Publisher>
 */
class PublisherRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Publisher::class);
    }

    public function fetchAll(): Pagerfanta
    {
        $query = $this->createQueryBuilder('p')
            ->orderBy('p.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    /**
     * @return Publisher[] Returns an array of Publisher objects
     */
    public function fetchAvailable(): array
    {
        return $this->createQueryBuilder('p')
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function fetchAvailablePaginated(): Pagerfanta
    {
        $query = $this->createQueryBuilder('p')
            ->orderBy('p.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllFiltered(FiltersDTO $dto): array
    {
        if (empty($dto->publishers)) {
            return [];
        }

        return $this->createQueryBuilder('p')
            ->where('p.deleted != true')
            ->andWhere('p.name IN(:filter)')
            ->setParameter('filter', $dto->publishers)
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
