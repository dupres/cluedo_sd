<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bridge\Doctrine\Security\User\UserLoaderInterface;
use App\Dto\UserFilter;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements UserLoaderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function loadUserByIdentifier(string $identifier): ?User
    {
        $entityManager = $this->getEntityManager();
        
        return $entityManager->createQuery(
            'SELECT u
            FROM App\Entity\User u
            WHERE u.username = :identifier
                OR u.email = :identifier'
        )
        ->setParameter('identifier', $identifier)
        ->getOneOrNullResult();
    }

    public function findByFilters(?UserFilter $filters = null):array
    {
        $qb = $this->createQueryBuilder('c');
        if (!empty($filters)){
            if (!empty($filters->username))
                $qb->andWhere('c.username Like :username')
                    ->setParameter('username','%'.addcslashes($filters->username, '%_\\').'%');
            if (!empty($filters->language))
                $qb->andWhere('c.language = :language')
                    ->setParameter('language',$filters->language->value);
        }
        $qb->orderBy('c.id', 'ASC');
        return $qb->getQuery()->getResult();
    }


}
