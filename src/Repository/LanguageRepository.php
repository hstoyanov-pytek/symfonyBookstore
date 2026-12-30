<?php

namespace App\Repository;

use App\Dto\FiltersDTO;
use App\Entity\Language;
use App\Interface\CommonRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Pagerfanta\Doctrine\ORM\QueryAdapter;
use Pagerfanta\Pagerfanta;
use Pagerfanta\Adapter\ArrayAdapter;

/**
 * @extends ServiceEntityRepository<Language>
 */
class LanguageRepository extends ServiceEntityRepository implements CommonRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Language::class);
    }

    public function fetchAll(bool $fetchAvailable = false): Pagerfanta
    {
        $query = $this->createQueryBuilder('languages');
        if($fetchAvailable)
        {
            $query->where('languages.deleted = false');
        }

        $query->orderBy('languages.id', 'ASC')
        ->getQuery();


        return new Pagerfanta(new QueryAdapter($query));
    }
    /**
     * @return Language[] Returns an array of Languages objects
     */
    public function fetchAvailable(): array
    {
        return $this->createQueryBuilder('languages')
            ->orderBy('languages.id', 'ASC')
            ->getQuery()
            ->getResult();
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
    public function findOneById(string $id): ?Language
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    public function existsById(string $id): bool
    {
        return 0 < $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->andWhere('l.id = :id')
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

        $query = $this->createQueryBuilder('l')
                ->where('l.deleted != true')
                ->andWhere('l.name IN(:filter)')
                ->setParameter('filter', $names)
                ->orderBy('l.id', 'ASC')
                ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }


    public function getEmptyArray(): Pagerfanta
    {
        return new Pagerfanta(new ArrayAdapter([]));
    }
}
