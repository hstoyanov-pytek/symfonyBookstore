<?php

namespace App\Repository;

use App\Dto\FiltersDTO;
use App\Entity\Genre;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Pagerfanta\Adapter\ArrayAdapter;


/**
 * @extends ServiceEntityRepository<Genre>
 */
class GenreRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Genre::class);
    }

    public function fetchAll(bool $fetchAvailable = false): Pagerfanta
    {
        $query = $this->createQueryBuilder('genres');

        if($fetchAvailable)
        {
            $query->where('genres.deleted = false');
        }

            $query->orderBy('genres.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }
    /**
     * @return Genre[] Returns an array of Genre objects
     */
    public function fetchAvailable(): array
    {
        return $this->createQueryBuilder('genre')
            ->orderBy('genre.id', 'ASC')
            ->getQuery()
            ->getResult();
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

    public function findOneById(string $id): ?Genre
    {
        return $this->createQueryBuilder('g')
            ->andWhere('g.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

    public function existsById(string $id): bool
    {
        return 0 < $this->createQueryBuilder('g')
            ->select('COUNT(g.id)')
            ->andWhere('g.id = :id')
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

        $query = $this->createQueryBuilder('g')
                ->where('g.deleted != true')
                ->andWhere('g.name IN(:filter)')
                ->setParameter('filter', $names)
                ->orderBy('g.id', 'ASC')
                ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }


    public function getEmptyArray(): Pagerfanta
    {
        return new Pagerfanta(new ArrayAdapter([]));
    }
}
