<?php

namespace App\Repository;

use App\Entity\SocieteLivraison;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SocieteLivraisonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SocieteLivraison::class);
    }

    public function save(SocieteLivraison $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(SocieteLivraison $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByName(string $name): ?SocieteLivraison
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.nomSociete = :name')
            ->setParameter('name', $name)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByTelephone(string $telephone): ?SocieteLivraison
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.telephone = :telephone')
            ->setParameter('telephone', $telephone)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findWithDeliveries(): array
    {
        return $this->createQueryBuilder('s')
            ->leftJoin('s.deliveries', 'd')
            ->addSelect('d')
            ->getQuery()
            ->getResult();
    }

    public function searchByNom(string $nom): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.nomSociete LIKE :nom')
            ->setParameter('nom', '%' . $nom . '%')
            ->getQuery()
            ->getResult();
    }
}
