<?php

namespace App\Controller;

use App\Repository\ClientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class ClientController extends AbstractController
{
    // ✅ afficher uniquement clients
    #[Route('/api/clients', methods: ['GET'])]
    public function getClients(ClientRepository $repo): JsonResponse
    {
        $clients = $repo->findClients();

        return $this->json($clients);
    }

    // ✅ afficher uniquement admins
    #[Route('/api/admins', methods: ['GET'])]
    public function getAdmins(ClientRepository $repo): JsonResponse
    {
        $admins = $repo->findAdmins();

        return $this->json($admins);
    }
}