<?php

namespace App\Repository;

use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CommandeRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry
    ) {
        parent::__construct(
            $registry,
            Commande::class
        );
    }

    // =========================
    // COMMANDE PANIER CLIENT
    // =========================

   public function findPanierByClient(
    mixed $client
): ?Commande {

        return $this->createQueryBuilder('c')

            ->andWhere(
                'c.client = :client'
            )

            ->andWhere(
                'c.statutCommande = :statut'
            )

            ->setParameter(
                'client',
                $client
            )

            ->setParameter(
                'statut',
                'En panier'
            )

            ->getQuery()

            ->getOneOrNullResult();
    }

    // =========================
    // COMMANDES VALIDÉES
    // =========================

    public function findCommandesValidees()
    {
        return $this->createQueryBuilder('c')

            ->andWhere(
                'c.statutCommande = :statut'
            )

            ->setParameter(
                'statut',
                'Validée'
            )

            ->orderBy(
                'c.dateCommande',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =========================
    // COMMANDES CLIENT
    // =========================

 public function findByClient(
    mixed $client
): array {

        return $this->createQueryBuilder('c')

            ->andWhere(
                'c.client = :client'
            )

            ->setParameter(
                'client',
                $client
            )

            ->orderBy(
                'c.dateCommande',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =========================
    // TOTAL COMMANDES
    // =========================

    public function getTotalMontantValide()
    {
        return $this->createQueryBuilder('c')

            ->select(
                'SUM(c.montantTotal)'
            )

            ->andWhere(
                'c.statutCommande = :statut'
            )

            ->setParameter(
                'statut',
                'Validée'
            )

            ->getQuery()

            ->getSingleScalarResult();
    }
}