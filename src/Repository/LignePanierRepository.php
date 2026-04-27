<?php

namespace App\Repository;

use App\Entity\LignePanier;
use App\Entity\Panier;
use App\Entity\Produit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LignePanierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LignePanier::class);
    }

    // 🔥 Trouver ligne panier par produit (IMPORTANT)
    public function findByPanierAndProduit(Panier $panier, Produit $produit): ?LignePanier
    {
        return $this->createQueryBuilder('lp')
            ->andWhere('lp.panier = :panier')
            ->andWhere('lp.produit = :produit')
            ->setParameter('panier', $panier)
            ->setParameter('produit', $produit)
            ->getQuery()
            ->getOneOrNullResult();
    }

    // 🔥 Récupérer lignes d’un panier
    public function findByPanier(Panier $panier): array
    {
        return $this->createQueryBuilder('lp')
            ->andWhere('lp.panier = :panier')
            ->setParameter('panier', $panier)
            ->getQuery()
            ->getResult();
    }

    // 🔥 Calcul total panier (optionnel mais utile)
    public function getTotalPanier(Panier $panier): float
    {
        $result = $this->createQueryBuilder('lp')
            ->select('SUM(lp.prix * lp.quantite) as total')
            ->andWhere('lp.panier = :panier')
            ->setParameter('panier', $panier)
            ->getQuery()
            ->getSingleScalarResult();

        return (float) $result;
    }
}