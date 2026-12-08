<?php

namespace App\Repository;

use App\Entity\Participation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Dto\ParticipationFilter;

/**
 * @extends ServiceEntityRepository<Participation>
 */
class ParticipationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Participation::class);
    }

    public function findByFilters(?ParticipationFilter $filters = null):array
    {
        $qb = $this->createQueryBuilder('c');
        if (!empty($filters)){
            if ($filters->isBot!==null){
                if (in_array(strtolower($filters->isBot), ['true','1'])){
                    $qb->andWhere('c.isBot = 1');
                }else{
                    $qb->andWhere('c.isBot = 0');
                }
            }
            if ($filters->playOrder!==null){
                $qb->andWhere('c.playOrder = :playOrder')
                    ->setParameter('playOrder',$filters->playOrder);
            }
            if ($filters->hasWon!==null){
                if (in_array(strtolower($filters->hasWon), ['true','1'])){
                    $qb->andWhere('c.hasWon = 1');
                }else{
                    $qb->andWhere('c.hasWon = 0');
                }
            }
            if ($filters->eliminatedRound!==null){
                $qb->andWhere('c.eliminatedRound = :eliminatedRound')
                    ->setParameter('eliminatedRound',$filters->eliminatedRound);
            }
            if ($filters->cardsAcquired!==null){
                $qb->andWhere('c.cardsAcquired = :cardsAcquired')
                    ->setParameter('cardsAcquired',$filters->cardsAcquired);
            }
            if ($filters->hypothesesCount!==null){
                $qb->andWhere('c.hypothesesCount = :hypothesesCount')
                    ->setParameter('hypothesesCount',$filters->hypothesesCount);
            }
            if ($filters->cardsShown!==null){
                $qb->andWhere('c.cardsShown = :cardsShown')
                    ->setParameter('cardsShown',$filters->cardsShown);
            }
            if ($filters->cardsViewed!==null){
                $qb->andWhere('c.cardsViewed = :cardsViewed')
                    ->setParameter('cardsViewed',$filters->cardsViewed);
            }
            if ($filters->distanceWalked!==null){
                $qb->andWhere('c.distanceWalked = :distanceWalked')
                    ->setParameter('distanceWalked',$filters->distanceWalked);
            }
            if ($filters->destinationsReached!==null){
                $qb->andWhere('c.destinationsReached = :destinationsReached')
                    ->setParameter('destinationsReached',$filters->destinationsReached);
            }
        }
        $qb->orderBy('c.id', 'ASC');
        return $qb->getQuery()->getResult();
    }
}
