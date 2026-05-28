<?php

namespace App\Repository;

use App\Entity\Facture;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Facture>
 */
class FactureRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Facture::class);
    }

    public function save(Facture $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Facture $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByClient(int $clientId): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.client = :clientId')
            ->setParameter('clientId', $clientId)
            ->orderBy('f.dateFacture', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByStatut(string $statut): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.statut = :statut')
            ->setParameter('statut', $statut)
            ->orderBy('f.dateFacture', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByDateRange(\DateTimeImmutable $startDate, \DateTimeImmutable $endDate): array
    {
        return $this->createQueryBuilder('f')
            ->where('f.dateFacture >= :startDate')
            ->andWhere('f.dateFacture <= :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->orderBy('f.dateFacture', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getTotalChiffreAffaires(\DateTimeImmutable $startDate, \DateTimeImmutable $endDate): ?string
    {
        $result = $this->createQueryBuilder('f')
            ->select('SUM(f.montantTTC)')
            ->where('f.dateFacture >= :startDate')
            ->andWhere('f.dateFacture <= :endDate')
            ->andWhere('f.statut = :statut')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('statut', 'payee')
            ->getQuery()
            ->getSingleScalarResult();

        return $result ?: '0.00';
    }
}
