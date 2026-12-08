<?php

namespace App\Repository;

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
        $query = $this->createQueryBuilder('l')
        ->orderBy('l.id', 'ASC')
        ->getQuery();

        return new Pagerfanta(new QueryAdapter($query));
    }
}
