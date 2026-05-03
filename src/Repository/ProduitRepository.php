<?php

namespace App\Repository;

use App\Entity\Produit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProduitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produit::class);
    }

    // ✅ SAVE
    public function save(Produit $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // ✅ DELETE
    public function remove(Produit $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    // ✅ PAR CATÉGORIE
    public function findByCategory(int $categoryId): array
    {
        return $this->createQueryBuilder('p')
            ->join('p.categorie', 'c')
            ->andWhere('c.id = :categoryId')
            ->setParameter('categoryId', $categoryId)
            ->getQuery()
            ->getResult();
    }

    // ✅ PAR TYPE (solaire / optique)
    public function findByType(string $type): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.type = :type')
            ->setParameter('type', $type)
            ->getQuery()
            ->getResult();
    }

    // ✅ PAR GENRE (homme / femme / mixte)
    public function findByGenre(string $genre): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.genre = :genre')
            ->setParameter('genre', $genre)
            ->getQuery()
            ->getResult();
    }

    // ✅ PRODUITS EN PROMO
    public function findPromotionProducts(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.tauxPromotion IS NOT NULL')
            ->andWhere('p.tauxPromotion > 0')
            ->getQuery()
            ->getResult();
    }

    // ✅ PRODUITS DISPONIBLES
    public function findAvailableProducts(): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.stock > 0')
            ->andWhere('p.status = true')
            ->getQuery()
            ->getResult();
    }

    // ✅ RECHERCHE PAR NOM
    public function searchByName(string $name): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('LOWER(p.nom) LIKE LOWER(:name)')
            ->setParameter('name', '%' . $name . '%')
            ->getQuery()
            ->getResult();
    }

    // ✅ PAR MARQUE
    public function findByMarque(string $marque): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.marque = :marque')
            ->setParameter('marque', $marque)
            ->getQuery()
            ->getResult();
    }
}