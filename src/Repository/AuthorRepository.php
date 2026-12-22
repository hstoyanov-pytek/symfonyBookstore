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

    public function fetchAll(bool $fetchAvailable = false): Pagerfanta
    {
        $query = $this->createQueryBuilder('author');
        if($fetchAvailable)
        {
            $query->where('author.deleted = false');
        }
        $query->orderBy('author.id', 'ASC')
            ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    /**
     * @return Author[] Returns an array of Author objects
     */
    public function fetchAvailable(): array
    {
        return $this->createQueryBuilder('author')
            ->where('author.deleted = false')
            ->orderBy('author.name', 'ASC')
            ->getQuery()
            ->getResult();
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

        $query = $this->createQueryBuilder('a')
                ->where('a.deleted != true')
                ->andWhere('a.name IN(:filter)')
                ->setParameter('filter', $names)
                ->orderBy('a.id', 'ASC')
                ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }

    public function fetchAllFiltered(FiltersDTO $dto): array
    {
        if (empty($dto->getAuthors())) {
            return [];
        }

        return $this->createQueryBuilder('a')
                ->where('a.deleted != true')
                ->andWhere('a.name IN(:filter)')
                ->setParameter('filter', $dto->getAuthors())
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

    public function existsById(int $id): bool
    {
        return 0 < $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->andWhere('a.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
