<?php

namespace App\Repository;

use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CommandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commande::class);
    }

    public function save(Commande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Commande $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function findByClient(int $clientId): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.client = :clientId')
            ->setParameter('clientId', $clientId)
            ->getQuery()
            ->getResult();
    }

    public function findByStatus(string $status): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.statutCommande = :status')
            ->setParameter('status', $status)
            ->getQuery()
            ->getResult();
    }

    public function findByDateRange(\DateTimeInterface $startDate, \DateTimeInterface $endDate): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.dateCommande BETWEEN :startDate AND :endDate')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    public function findByReference(string $reference): ?Commande
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.reference = :reference')
            ->setParameter('reference', $reference)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByType(string $type): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.typeCommande = :type')
            ->setParameter('type', $type)
            ->getQuery()
            ->getResult();
    }

    public function findWithOrderItems(): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.orderItems', 'oi')
            ->addSelect('oi')
            ->getQuery()
            ->getResult();
    }

    public function findWithPaymentAndDelivery(): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.payment', 'p')
            ->leftJoin('c.delivery', 'd')
            ->addSelect('p')
            ->addSelect('d')
            ->getQuery()
            ->getResult();
    }
}
