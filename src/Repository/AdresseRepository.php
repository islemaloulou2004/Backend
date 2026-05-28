<?php

namespace App\Repository;

use App\Entity\Adresse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Adresse>
 */
class AdresseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Adresse::class);
    }

    public function save(Adresse $adresse, bool $flush = false): void
    {
        $this->getEntityManager()->persist($adresse);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Adresse $adresse, bool $flush = false): void
    {
        $this->getEntityManager()->remove($adresse);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByClient(int $clientId): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.client = :clientId')
            ->setParameter('clientId', $clientId)
            ->orderBy('a.isDefault', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
