<?php

namespace App\Repository;

use App\Dto\GameFilter;
use App\Entity\Game;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Enum\GameStatus;
use LogicException;

/**
 * @extends ServiceEntityRepository<Game>
 */
class GameRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Game::class);
    }

    public function findByFilters(?GameFilter $filters = null): array
    {
        $qb = $this->createQueryBuilder('c');

        if (!empty($filters)){
            if (!empty($filters->createdAt))
                $qb->andWhere('c.createdAt Like :createdAt')
                    ->setParameter('createdAt','%'.$filters->createdAt.'%');
            if (!empty($filters->startedAt))
                $qb->andWhere('c.startedAt Like :startedAt')
                    ->setParameter('startedAt','%'.$filters->startedAt.'%');
            if (!empty($filters->endedAt))
                $qb->andWhere('c.endedAt Like :endedAt')
                    ->setParameter('endedAt','%'.$filters->endedAt.'%');
            if ($filters->status!==null)
                $qb->andWhere('c.status = :status')
                    ->setParameter('status',$filters->status);
            if ($filters->playersCount!==null)
                $qb->andWhere('c.playersCount = :playersCount')
                    ->setParameter('playersCount',$filters->playersCount);
            if ($filters->rounds!==null)
                $qb->andWhere('c.rounds = :rounds')
                    ->setParameter('rounds',$filters->rounds);
            if ($filters->isFinished !== null){
                if (in_array(strtolower($filters->isFinished), ['true','1'])){
                    $qb->andWhere('c.endedAt IS NOT NULL');
                }else{
                    $qb->andWhere('c.endedAt IS NULL');
                }
            }
        }
        $qb->orderBy('c.id', 'ASC');
        return $qb->getQuery()->getResult();
    }

}
