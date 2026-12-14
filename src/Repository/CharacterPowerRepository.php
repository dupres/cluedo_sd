<?php

namespace App\Repository;

use App\Entity\CharacterPower;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Dto\CharacterPowerFilter;
/**
 * @extends ServiceEntityRepository<CharacterPower>
 */
class CharacterPowerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CharacterPower::class);
    }

    public function findByFilters(?CharacterPowerFilter $filters = null): array
    {
        $qb = $this->createQueryBuilder('c');

        if (!empty($filters)){
            if (!empty($filters->name))
                $qb->andWhere('c.name Like :name')
                    ->setParameter('name','%'.$filters->name.'%');
            if (!empty($filters->code))
                $qb->andWhere('c.code = :code')
                    ->setParameter('code', $filters->code);
            if (!empty($filters->description))
                $qb->andWhere('c.description Like :description')
                    ->setParameter('description','%'.$filters->description.'%');
        }
        $qb->orderBy('c.id', 'ASC');
        return $qb->getQuery()->getResult();
    }
}
