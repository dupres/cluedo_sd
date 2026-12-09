<?php

namespace App\Repository;

use App\Entity\Collects;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Dto\CollectsFilter;

/**
 * @extends ServiceEntityRepository<Collects>
 */
class CollectsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Collects::class);
    }
    
    public function findByFilters(?CollectsFilter $filters = null):array
    {
        $qb = $this->createQueryBuilder('c');
        if (!empty($filters)){
            if ($filters->acquisitionRound!==null){
                $qb->andWhere('c.acquisitionRound = :round')
                    ->setParameter('round',$filters->acquisitionRound);
            }
        }
        $qb->orderBy('c.id', 'ASC');
        return $qb->getQuery()->getResult();
    }
}
