<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Repository\NotificationRepository;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/notifications')]
class NotificationController extends AbstractController
{

    // =====================================================
    // GET ALL NOTIFICATIONS
    // =====================================================

    #[Route(
        '',
        methods: ['GET']
    )]

    public function index(
        NotificationRepository $notificationRepository
    ): JsonResponse {
        $user = $this->getUser();
        
        if (!$user) {
            return $this->json([
                'data' => [],
                'total' => 0
            ]);
        }

        // Get notifications for the current user or global notifications
        $notifications = $notificationRepository->createQueryBuilder('n')
            ->where('n.utilisateur = :user OR n.utilisateur IS NULL')
            ->andWhere('n.roleCible = :role OR n.roleCible = :all OR n.roleCible IS NULL')
            ->setParameter('user', $user)
            ->setParameter('role', in_array('ROLE_ADMIN', $user->getRoles()) ? 'ADMIN' : 'CLIENT')
            ->setParameter('all', 'TOUS')
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        $data = [];

        foreach ($notifications as $notification)
        {
            $data[] = [
                'id' => (string)$notification->getId(),
                'type' => $notification->getTypeNotification() ?? 'system',
                'notifiable_type' => 'App\\Entity\\Notification',
                'notifiable_id' => $notification->getId(),
                'data' => [
                    'title' => $notification->getTitre() ?? '',
                    'message' => $notification->getMessage() ?? '',
                    'type' => $notification->getTypeNotification() ?? 'system'
                ],
                'read_at' => $notification->isRead() ? $notification->getUpdatedAt()?->format('Y-m-d H:i:s') : null,
                'created_at' => $notification->getCreatedAt()?->format('Y-m-d H:i:s'),
                'updated_at' => $notification->getUpdatedAt()?->format('Y-m-d H:i:s'),
                'deleted_at' => null
            ];
        }

        return $this->json([
            'data' => $data,
            'total' => count($data)
        ]);
    }

    // =====================================================
    // MARK AS READ
    // =====================================================

    #[Route('/read/{id}', methods: ['PUT'])]
    public function markAsRead(
        int $id,
        NotificationRepository $notificationRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $notification =
            $notificationRepository
                ->find($id);

        if (!$notification)
        {
            return $this->json([

                'message' =>
                    'Notification introuvable'

            ], 404);
        }

        $notification->setIsRead(true);

        $entityManager->flush();

        return $this->json([

            'message' =>
                'Notification marquée comme lue'

        ]);
    }

    // =====================================================
    // DELETE NOTIFICATION
    // =====================================================

    #[Route('/delete/{id}', methods: ['DELETE'])]
    public function deleteNotification(
        int $id,
        NotificationRepository $notificationRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $notification =
            $notificationRepository
                ->find($id);

        if (!$notification)
        {
            return $this->json([

                'message' =>
                    'Notification introuvable'

            ], 404);
        }

        $entityManager->remove(
            $notification
        );

        $entityManager->flush();

        return $this->json([

            'message' =>
                'Notification supprimée avec succès'

        ]);
    }

    // =====================================================
    // COUNT UNREAD
    // =====================================================

    #[Route('/count-unread', methods: ['GET'])]
    public function countUnread(
        NotificationRepository $notificationRepository
    ): JsonResponse {

        $count =
            $notificationRepository
                ->count(['isRead' => false]);

        return $this->json([

            'unread_notifications' =>
                $count

        ]);
    }

    // =====================================================
    // MARK ALL AS READ
    // =====================================================

    #[Route('/read-all', methods: ['PUT'])]
    public function markAllAsRead(
        NotificationRepository $notificationRepository,
        EntityManagerInterface $entityManager
    ): JsonResponse {

        $notifications =
            $notificationRepository
                ->findBy(['isRead' => false]);

        foreach ($notifications as $notification) {
            $notification->setIsRead(true);
        }

        $entityManager->flush();

        return $this->json([

            'message' =>
                'Toutes les notifications marquées comme lues'

        ]);
    }
}