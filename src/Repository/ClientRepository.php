<?php

namespace App\Repository;

use App\Entity\Client;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

use Doctrine\Persistence\ManagerRegistry;

class ClientRepository
extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry
    )
    {
        parent::__construct(
            $registry,
            Client::class
        );
    }

    // =========================
    // SAVE
    // =========================

    public function save(
        Client $entity,
        bool $flush = false
    ): void
    {
        $this->getEntityManager()
            ->persist($entity);

        if ($flush)
        {
            $this->getEntityManager()
                ->flush();
        }
    }

    // =========================
    // REMOVE
    // =========================

    public function remove(
        Client $entity,
        bool $flush = false
    ): void
    {
        $this->getEntityManager()
            ->remove($entity);

        if ($flush)
        {
            $this->getEntityManager()
                ->flush();
        }
    }

    // =========================
    // SEARCH CLIENTS
    // =========================

    public function search(
        ?string $term
    ): array
    {
        $qb =
            $this->createQueryBuilder('c');

        if ($term)
        {
            $qb

                ->where(
                    'c.nom LIKE :term'
                )

                ->orWhere(
                    'c.email LIKE :term'
                )

                ->orWhere(
                    'c.telephone LIKE :term'
                )

                ->orWhere(
                    'c.ville LIKE :term'
                )

                ->setParameter(
                    'term',
                    '%' . $term . '%'
                );
        }

        return $qb

            ->orderBy(
                'c.id',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =========================
    // FIND BY EMAIL
    // =========================

    public function findByEmail(
        string $email
    ): ?Client
    {
        return $this->createQueryBuilder('c')

            ->andWhere(
                'c.email = :email'
            )

            ->setParameter(
                'email',
                $email
            )

            ->getQuery()

            ->getOneOrNullResult();
    }

    // =========================
    // FIND ACTIVE CLIENTS
    // =========================

    public function findActiveClients(): array
    {
        return $this->createQueryBuilder('c')

            ->andWhere(
                'c.status = :status'
            )

            ->setParameter(
                'status',
                'Actif'
            )

            ->orderBy(
                'c.id',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =========================
    // COUNT CLIENTS
    // =========================

    public function countClients(): int
    {
        return $this->createQueryBuilder('c')

            ->select(
                'COUNT(c.id)'
            )

            ->getQuery()

            ->getSingleScalarResult();
    }
}