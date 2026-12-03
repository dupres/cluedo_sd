<?php

namespace App\Repository;

use App\Entity\Character;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Dto\CharacterFilter;
use App\Enum\ItemType;

/**
 * @extends ServiceEntityRepository<Character>
 */
class CharacterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Character::class);
    }

    public function findByFilters(?CharacterFilter $filters = null): array
    {
        $qb = $this->createQueryBuilder('c');

        if (!empty($filters)){
            if (!empty($filters->name))
                $qb->andWhere('c.name Like :name')
                    ->setParameter('name','%'.$filters->name.'%');
            if (!empty($filters->favoriteItemType))
                $qb->andWhere('c.favoriteItemType = :favoriteItemType')
                    ->setParameter('favoriteItemType', $filters->favoriteItemType);
        }
        $qb->orderBy('c.id', 'ASC');
        return $qb->getQuery()->getResult();
    }

}
