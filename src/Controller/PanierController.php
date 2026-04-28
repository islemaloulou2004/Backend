<?php

namespace App\Controller;

use App\Entity\Panier;
use App\Service\PanierService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\ClientRepository;

#[Route('/api/paniers')]
class PanierController extends AbstractController
{
    public function __construct(
        private PanierService $panierService,
        private EntityManagerInterface $em,
        private ClientRepository $clientRepository
    ) {}

    // ✅ GET ALL PANIERS
    #[Route('', methods: ['GET'])]
    public function getAll(): JsonResponse
    {
        return $this->json($this->panierService->getAll());
    }

    // ✅ CREATE OU GET PANIER (1 panier par client)
    #[Route('', methods: ['POST'])]
    public function createOrGetPanier(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['clientId'])) {
            return $this->json([
                'error' => 'clientId manquant'
            ], 400);
        }

        $client = $this->clientRepository->find($data['clientId']);

        if (!$client) {
            return $this->json([
                'error' => 'Client introuvable'
            ], 404);
        }

        // 🔥 Vérifier si panier existe déjà
        $existingPanier = $this->em->getRepository(Panier::class)
            ->findOneBy(['client' => $client]);

        if ($existingPanier) {
            return $this->json([
                'message' => 'Panier existant récupéré',
                'id' => $existingPanier->getId()
            ], 200);
        }

        // ✅ Créer nouveau panier
        $panier = new Panier();
        $panier->setClient($client);

        $this->em->persist($panier);
        $this->em->flush();

        return $this->json([
            'message' => 'Panier créé',
            'id' => $panier->getId()
        ], 201);
    }

    // ✅ AJOUTER PRODUIT AU PANIER
    #[Route('/{id}/produits', methods: ['POST'])]
    public function ajouterProduit(int $id, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['produitId'])) {
            return $this->json([
                'error' => 'produitId manquant'
            ], 400);
        }

        try {
            $panier = $this->panierService->ajouterProduit(
                $id,
                $data['produitId'],
                $data['quantite'] ?? 1
            );

            return $this->json([
                'success' => true,
                'panier_id' => $panier->getId()
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }

    // ✅ GET PANIER DETAIL
    #[Route('/{id}', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function getPanier(int $id): JsonResponse
    {
        try {
            return $this->json(
                $this->panierService->getPanier($id)
            );
        } catch (\Exception $e) {
            return $this->json([
                'error' => $e->getMessage()
            ], 404);
        }
    }
}