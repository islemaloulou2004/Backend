<?php

namespace App\Repository;

use App\Entity\Livraison;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LivraisonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livraison::class);
    }

    public function save(Livraison $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Livraison $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByStatut(string $statut): array
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.statutLivraison = :statut')
            ->setParameter('statut', $statut)
            ->getQuery()
            ->getResult();
    }

    public function findByDateRange(\DateTimeInterface $startDate, \DateTimeInterface $endDate): array
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.dateExpedition BETWEEN :startDate AND :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    public function findBySocieteLivraison(int $societeId): array
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.societeLivraison = :societeId')
            ->setParameter('societeId', $societeId)
            ->getQuery()
            ->getResult();
    }

    public function findByNumeroSuivi(string $numeroSuivi): ?Livraison
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.numeroSuivi = :numeroSuivi')
            ->setParameter('numeroSuivi', $numeroSuivi)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findWithCommande(): array
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.commande', 'c')
            ->addSelect('c')
            ->getQuery()
            ->getResult();
    }

    public function findWithSocieteLivraison(): array
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.societeLivraison', 's')
            ->addSelect('s')
            ->getQuery()
            ->getResult();
    }
}
