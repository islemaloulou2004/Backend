<?php

namespace App\Repository;

use App\Entity\Utilisateur;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

use Doctrine\Persistence\ManagerRegistry;

class UtilisateurRepository
extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry
    ) {

        parent::__construct(
            $registry,
            Utilisateur::class
        );
    }

    // =========================
    // FIND BY EMAIL
    // =========================

    public function findByEmail(
        string $email
    ): ?Utilisateur {

        return $this->createQueryBuilder('u')

            ->andWhere(
                'u.email = :email'
            )

            ->setParameter(
                'email',
                $email
            )

            ->getQuery()

            ->getOneOrNullResult();
    }

    // =========================
    // CHECK IF EMAIL EXISTS
    // =========================

    public function emailExists(
        string $email
    ): bool {

        return (bool)

            $this->createQueryBuilder('u')

                ->select('COUNT(u.id)')

                ->andWhere(
                    'u.email = :email'
                )

                ->setParameter(
                    'email',
                    $email
                )

                ->getQuery()

                ->getSingleScalarResult();
    }

    // =========================
    // FIND ACTIVE USERS
    // =========================

    public function findActiveUsers(): array
    {
        return $this->createQueryBuilder('u')

            ->andWhere(
                'u.isActive = :active'
            )

            ->setParameter(
                'active',
                true
            )

            ->orderBy(
                'u.id',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =========================
    // FIND INACTIVE USERS
    // =========================

    public function findInactiveUsers(): array
    {
        return $this->createQueryBuilder('u')

            ->andWhere(
                'u.isActive = :active'
            )

            ->setParameter(
                'active',
                false
            )

            ->orderBy(
                'u.id',
                'DESC'
            )

            ->getQuery()

            ->getResult();
    }

    // =========================
    // SEARCH USERS
    // =========================

    public function searchUsers(
        string $keyword
    ): array {

        return $this->createQueryBuilder('u')

            ->andWhere(

                'u.nom LIKE :keyword
                OR u.prenom LIKE :keyword
                OR u.email LIKE :keyword'
            )

            ->setParameter(
                'keyword',
                '%' . $keyword . '%'
            )

            ->orderBy(
                'u.nom',
                'ASC'
            )

            ->getQuery()

            ->getResult();
    }

    // =========================
    // FIND USERS BY ROLE
    // =========================

    public function findByRole(
        string $role
    ): array {

        return $this->createQueryBuilder('u')

            ->andWhere(
                'u.roles LIKE :role'
            )

            ->setParameter(
                'role',
                '%'.$role.'%'
            )

            ->getQuery()

            ->getResult();
    }

    // =========================
    // COUNT USERS
    // =========================

    public function countUsers(): int
    {
        return (int)

            $this->createQueryBuilder('u')

                ->select('COUNT(u.id)')

                ->getQuery()

                ->getSingleScalarResult();
    }

    // =========================
    // COUNT ACTIVE USERS
    // =========================

    public function countActiveUsers(): int
    {
        return (int)

            $this->createQueryBuilder('u')

                ->select('COUNT(u.id)')

                ->andWhere(
                    'u.isActive = :active'
                )

                ->setParameter(
                    'active',
                    true
                )

                ->getQuery()

                ->getSingleScalarResult();
    }

    // =========================
    // FIND RECENT USERS
    // =========================

    public function findRecentUsers(
        int $limit = 5
    ): array {

        return $this->createQueryBuilder('u')

            ->orderBy(
                'u.createdAt',
                'DESC'
            )

            ->setMaxResults($limit)

            ->getQuery()

            ->getResult();
    }
}