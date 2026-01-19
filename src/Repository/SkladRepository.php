<?php

namespace App\Repository;

use App\Entity\Sklad;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Sklad>
 */
class SkladRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sklad::class);
    }

    public function save(Sklad $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // najde sklady v danem meste
    public function findByMesto(string $mesto): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.mesto = :mesto')
            ->setParameter('mesto', $mesto)
            ->getQuery()
            ->getResult();
    }
}
