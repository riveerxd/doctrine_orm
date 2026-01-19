<?php

namespace App\Repository;

use App\Entity\Produkt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Produkt>
 */
class ProduktRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produkt::class);
    }

    public function save(Produkt $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Produkt $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // najde produkty podle kategorie
    public function findByKategorie(string $kategorie): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.kategorie = :kat')
            ->setParameter('kat', $kategorie)
            ->andWhere('p.aktivni = true')
            ->orderBy('p.nazev', 'ASC')
            ->getQuery()
            ->getResult();
    }

    // najde produkty skladem
    public function findSkladem(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.pocet_na_sklade > 0')
            ->andWhere('p.aktivni = true')
            ->getQuery()
            ->getResult();
    }
}
