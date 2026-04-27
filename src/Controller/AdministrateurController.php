<?php

namespace App\Controller;

use App\Entity\Administrateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class AdministrateurController extends AbstractController
{
    #[Route('/api/admins', methods: ['GET'])]
    public function list(EntityManagerInterface $em): JsonResponse
    {
        $admins = $em->getRepository(Administrateur::class)->findAll();

        $data = [];

        foreach ($admins as $admin) {
            $data[] = [
                'id' => $admin->getId(),
            ];
        }

        return $this->json($data);
    }

    #[Route('/api/admins', methods: ['POST'])]
    public function create(EntityManagerInterface $em): JsonResponse
    {
        $admin = new Administrateur();

        $em->persist($admin);
        $em->flush();

        return $this->json([
            'message' => 'Administrateur créé',
            'id' => $admin->getId()
        ]);
    }

    #[Route('/api/admins/{id}', methods: ['GET'])]
    public function show(Administrateur $admin): JsonResponse
    {
        return $this->json([
            'id' => $admin->getId(),
        ]);
    }

    #[Route('/api/admins/{id}', methods: ['DELETE'])]
    public function delete(Administrateur $admin, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($admin);
        $em->flush();

        return $this->json([
            'message' => 'Administrateur supprimé'
        ]);
    }
}