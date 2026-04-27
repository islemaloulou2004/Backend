<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Repository\NotificationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/notifications')]
class NotificationController extends AbstractController
{
    public function __construct(
        private NotificationRepository $notificationRepository,
        private EntityManagerInterface $entityManager
    ) {}

    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $notifications = $this->notificationRepository->findAll();
        $data = [];

        foreach ($notifications as $notification) {
            $data[] = [
                'id' => $notification->getIdNotification(),
                'type' => $notification->getTypeNotification(), // ✅ corrigé
                'message' => $notification->getMessage(),
                'dateEnvoi' => $notification->getDateEnvoi()->format('Y-m-d H:i:s'),
                'statut' => $notification->getStatutLecture(), // ✅ corrigé
                'client' => $notification->getClient()?->getId(),
            ];
        }

        return new JsonResponse($data);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $notification = $this->notificationRepository->find($id);

        if (!$notification) {
            return new JsonResponse(['error' => 'Notification not found'], 404);
        }

        return new JsonResponse([
            'id' => $notification->getIdNotification(),
            'type' => $notification->getTypeNotification(),
            'message' => $notification->getMessage(),
            'dateEnvoi' => $notification->getDateEnvoi()->format('Y-m-d H:i:s'),
            'statut' => $notification->getStatutLecture(),
            'client' => $notification->getClient()?->getId(),
        ]);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $notification = new Notification();
        $notification->setTypeNotification($data['type']); // ✅ corrigé
        $notification->setMessage($data['message']);
        $notification->setStatutLecture($data['statut'] ?? 'non_lu'); // ✅ corrigé

        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        return new JsonResponse([
            'id' => $notification->getIdNotification(),
            'message' => 'Notification created'
        ], 201);
    }

    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $notification = $this->notificationRepository->find($id);

        if (!$notification) {
            return new JsonResponse(['error' => 'Notification not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['type'])) {
            $notification->setTypeNotification($data['type']); // ✅ corrigé
        }

        if (isset($data['message'])) {
            $notification->setMessage($data['message']);
        }

        if (isset($data['statut'])) {
            $notification->setStatutLecture($data['statut']); // ✅ corrigé
        }

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Notification updated']);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $notification = $this->notificationRepository->find($id);

        if (!$notification) {
            return new JsonResponse(['error' => 'Notification not found'], 404);
        }

        $this->entityManager->remove($notification);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Notification deleted']);
    }

    #[Route('/{id}/mark-read', methods: ['POST'])]
    public function markAsRead(int $id): JsonResponse
    {
        $notification = $this->notificationRepository->find($id);

        if (!$notification) {
            return new JsonResponse(['error' => 'Notification not found'], 404);
        }

        $notification->marquerCommeLue();
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Marked as read']);
    }
}