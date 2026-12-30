<?php

namespace App\Repository;

use App\Dto\FiltersDTO;
use App\Entity\Publisher;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Pagerfanta\Adapter\ArrayAdapter;

/**
 * @extends ServiceEntityRepository<Publisher>
 */
class PublisherRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Publisher::class);
    }

    public function fetchAll(bool $fetchAvailable = false): Pagerfanta
    {
        $query = $this->createQueryBuilder('p');

        if($fetchAvailable)
        {
            $query->where('p.deleted = false');
        }

            $query->orderBy('p.id', 'ASC')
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

    public function fetchAllFiltered(FiltersDTO $dto): array
    {
        if (empty($dto->getPublishers())) {
            return [];
        }

        return $this->createQueryBuilder('p')
            ->where('p.deleted != true')
            ->andWhere('p.name IN(:filter)')
            ->setParameter('filter', $dto->getPublishers())
            ->orderBy('p.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findOneById(string $id): ?Publisher
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
    public function existsById(string $id): bool
    {
        return 0 < $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->andWhere('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function fetchEntitiesByFilter(array $dtos): ?Pagerfanta
    {
        if(empty($dtos))
        {
            return null;
        }

        $names = [];
        foreach($dtos as $dto)
        {
            $names[] = $dto->getName();
        }

        $query = $this->createQueryBuilder('p')
                ->where('p.deleted != true')
                ->andWhere('p.name IN(:filter)')
                ->setParameter('filter', $names)
                ->orderBy('p.id', 'ASC')
                ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }


    public function getEmptyArray(): Pagerfanta
    {
        return new Pagerfanta(new ArrayAdapter([]));
    }
}
