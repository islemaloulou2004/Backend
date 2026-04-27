<?php

namespace App\Repository;

use App\Entity\Paiement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PaiementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Paiement::class);
    }

    public function save(Paiement $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Paiement $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByModePaiement(string $modePaiement): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.modePaiement = :modePaiement')
            ->setParameter('modePaiement', $modePaiement)
            ->getQuery()
            ->getResult();
    }

    public function findByMontantRange(float $min, float $max): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.montant BETWEEN :min AND :max')
            ->setParameter('min', $min)
            ->setParameter('max', $max)
            ->getQuery()
            ->getResult();
    }

    public function findWithCommande(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.commande', 'c')
            ->addSelect('c')
            ->getQuery()
            ->getResult();
    }
}
