<?php

namespace App\Repository;

use App\Entity\Notification;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class NotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Notification::class);
    }

    // =========================
    // Notifications utilisateur
    // =========================
    public function findByUtilisateur(int $utilisateurId): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.utilisateur = :id')
            ->setParameter('id', $utilisateurId)
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // =========================
    // Notifications non lues
    // =========================
    public function findUnreadByUtilisateur(int $utilisateurId): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.utilisateur = :id')
            ->andWhere('n.isRead = false')
            ->setParameter('id', $utilisateurId)
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    // =========================
    // Nombre notifications non lues
    // =========================
    public function countUnread(int $utilisateurId): int
    {
        return (int) $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->andWhere('n.utilisateur = :id')
            ->andWhere('n.isRead = false')
            ->setParameter('id', $utilisateurId)
            ->getQuery()
            ->getSingleScalarResult();
    }

    // =========================
    // Notifications par type
    // =========================
    public function findByType(string $type): array
    {
        return $this->createQueryBuilder('n')
            ->andWhere('n.typeNotification = :type')
            ->setParameter('type', $type)
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}