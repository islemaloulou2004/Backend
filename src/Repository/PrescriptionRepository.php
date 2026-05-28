<?php

namespace App\Repository;

use App\Entity\Prescription;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

use Doctrine\Persistence\ManagerRegistry;

class PrescriptionRepository
    extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry
    ) {
        parent::__construct(
            $registry,
            Prescription::class
        );
    }

    // =====================================================
    // SAVE
    // =====================================================

    public function save(
        Prescription $entity,
        bool $flush = false
    ): void {

        $this->getEntityManager()->persist(
            $entity
        );

        if ($flush) {

            $this->getEntityManager()->flush();
        }
    }

    // =====================================================
    // REMOVE
    // =====================================================

    public function remove(
        Prescription $entity,
        bool $flush = false
    ): void {

        $this->getEntityManager()->remove(
            $entity
        );

        if ($flush) {

            $this->getEntityManager()->flush();
        }
    }

    // =====================================================
    // FIND ALL WITH CLIENT + COMMANDE
    // =====================================================

    public function findAllWithRelations(): array
    {
        return $this->createQueryBuilder('p')

            ->leftJoin('p.client', 'c')
            ->addSelect('c')

            ->leftJoin('p.commande', 'cmd')
            ->addSelect('cmd')

            ->orderBy(
                'p.dateUpload',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =====================================================
    // FIND BY CLIENT
    // =====================================================

    public function findByClient(
        int $clientId
    ): array {

        return $this->createQueryBuilder('p')

            ->leftJoin('p.client', 'c')
            ->addSelect('c')

            ->leftJoin('p.commande', 'cmd')
            ->addSelect('cmd')

            ->andWhere(
                'c.id = :clientId'
            )

            ->setParameter(
                'clientId',
                $clientId
            )

            ->orderBy(
                'p.dateUpload',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =====================================================
    // FIND BY STATUS
    // =====================================================

    public function findByStatus(
        string $status
    ): array {

        return $this->createQueryBuilder('p')

            ->leftJoin('p.client', 'c')
            ->addSelect('c')

            ->leftJoin('p.commande', 'cmd')
            ->addSelect('cmd')

            ->andWhere(
                'p.statutValidation = :status'
            )

            ->setParameter(
                'status',
                $status
            )

            ->orderBy(
                'p.dateUpload',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =====================================================
    // FIND EN ATTENTE
    // =====================================================

    public function findPending(): array
    {
        return $this->findByStatus(
            'EN_ATTENTE'
        );
    }

    // =====================================================
    // FIND VALIDEE
    // =====================================================

    public function findValidated(): array
    {
        return $this->findByStatus(
            'VALIDEE'
        );
    }

    // =====================================================
    // FIND REFUSEE
    // =====================================================

    public function findRejected(): array
    {
        return $this->findByStatus(
            'REFUSEE'
        );
    }

    // =====================================================
    // FIND BY COMMANDE
    // =====================================================

    public function findByCommande(
        int $commandeId
    ): ?Prescription {

        return $this->createQueryBuilder('p')

            ->leftJoin('p.commande', 'cmd')
            ->addSelect('cmd')

            ->leftJoin('p.client', 'c')
            ->addSelect('c')

            ->andWhere(
                'cmd.id = :commandeId'
            )

            ->setParameter(
                'commandeId',
                $commandeId
            )

            ->getQuery()

            ->getOneOrNullResult();
    }
}