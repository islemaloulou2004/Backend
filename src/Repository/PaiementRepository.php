<?php

namespace App\Repository;

use App\Entity\Paiement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PaiementRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry
    ) {
        parent::__construct(
            $registry,
            Paiement::class
        );
    }

    // =====================================================
    // SAVE
    // =====================================================

    public function save(
        Paiement $entity,
        bool $flush = false
    ): void {

        $this->getEntityManager()
            ->persist($entity);

        if ($flush) {

            $this->getEntityManager()
                ->flush();
        }
    }

    // =====================================================
    // REMOVE
    // =====================================================

    public function remove(
        Paiement $entity,
        bool $flush = false
    ): void {

        $this->getEntityManager()
            ->remove($entity);

        if ($flush) {

            $this->getEntityManager()
                ->flush();
        }
    }

    // =====================================================
    // FIND BY MODE PAIEMENT
    // =====================================================

    public function findByModePaiement(
        string $modePaiement
    ): array {

        return $this->createQueryBuilder('p')

            ->andWhere(
                'p.modePaiement = :modePaiement'
            )

            ->setParameter(
                'modePaiement',
                $modePaiement
            )

            ->orderBy(
                'p.id',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =====================================================
    // FIND BY STATUT
    // =====================================================

    public function findByStatut(
        string $statut
    ): array {

        return $this->createQueryBuilder('p')

            ->andWhere(
                'p.statut = :statut'
            )

            ->setParameter(
                'statut',
                $statut
            )

            ->orderBy(
                'p.id',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =====================================================
    // FIND BY MONTANT RANGE
    // =====================================================

    public function findByMontantRange(
        float $min,
        float $max
    ): array {

        return $this->createQueryBuilder('p')

            ->andWhere(
                'p.montant BETWEEN :min AND :max'
            )

            ->setParameter(
                'min',
                $min
            )

            ->setParameter(
                'max',
                $max
            )

            ->orderBy(
                'p.montant',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =====================================================
    // FIND WITH COMMANDE
    // =====================================================

    public function findWithCommande(): array
    {
        return $this->createQueryBuilder('p')

            ->leftJoin(
                'p.commande',
                'c'
            )

            ->addSelect('c')

            ->orderBy(
                'p.id',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =====================================================
    // TOTAL PAYMENTS
    // =====================================================

    public function getTotalMontant(): float
    {
        return (float)

            $this->createQueryBuilder('p')

                ->select(
                    'SUM(p.montant)'
                )

                ->getQuery()

                ->getSingleScalarResult();
    }

    // =====================================================
    // COUNT PAYMENTS
    // =====================================================

    public function countPaiements(): int
    {
        return (int)

            $this->createQueryBuilder('p')

                ->select(
                    'COUNT(p.id)'
                )

                ->getQuery()

                ->getSingleScalarResult();
    }
}