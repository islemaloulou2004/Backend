<?php

namespace App\Repository;

use App\Entity\LigneCommande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LigneCommandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LigneCommande::class);
    }

    public function save(LigneCommande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(LigneCommande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByCommande(int $commandeId): array
    {
        return $this->createQueryBuilder('lc')
            ->andWhere('lc.commande = :commandeId')
            ->setParameter('commandeId', $commandeId)
            ->getQuery()
            ->getResult();
    }

    public function findByPanier(int $panierId): array
    {
        return $this->createQueryBuilder('lc')
            ->andWhere('lc.panier = :panierId')
            ->setParameter('panierId', $panierId)
            ->getQuery()
            ->getResult();
    }

    public function findByProduit(int $produitId): array
    {
        return $this->createQueryBuilder('lc')
            ->andWhere('lc.produit = :produitId')
            ->setParameter('produitId', $produitId)
            ->getQuery()
            ->getResult();
    }

    public function findWithProduit(): array
    {
        return $this->createQueryBuilder('lc')
            ->leftJoin('lc.produit', 'p')
            ->addSelect('p')
            ->getQuery()
            ->getResult();
    }
}
