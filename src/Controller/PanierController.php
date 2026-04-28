<?php

namespace App\Controller;

use App\Service\PanierService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/api/paniers')]
class PanierController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function getAll(): JsonResponse
{
    // à adapter selon ton service ou repo
    return $this->json([
        'message' => 'Liste des paniers (à implémenter)'
    ]);
    }
    public function __construct(
        private PanierService $panierService
    ) {}

    #[Route('/ajouter', methods: ['POST'])]
    public function ajouterProduit(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['panierId']) || empty($data['produitId'])) {
            return $this->json([
                'success' => false,
                'error' => 'Champs manquants'
            ], 400);
        }

        try {
            $panier = $this->panierService->ajouterProduit(
                $data['panierId'],
                $data['produitId'],
                $data['quantite'] ?? 1
            );

            return $this->json([
                'success' => true,
                'message' => 'Produit ajouté au panier',
                'panier_id' => $panier->getId()
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    #[Route('/supprimer', methods: ['DELETE'])]
    public function supprimerProduit(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['panierId']) || empty($data['produitId'])) {
            return $this->json([
                'success' => false,
                'error' => 'Champs manquants'
            ], 400);
        }

        try {
            $this->panierService->supprimerProduit(
                $data['panierId'],
                $data['produitId']
            );

            return $this->json([
                'success' => true,
                'message' => 'Produit supprimé du panier'
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    #[Route('/modifier', methods: ['PUT'])]
    public function modifierQuantite(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['panierId']) || empty($data['produitId']) || !isset($data['quantite'])) {
            return $this->json([
                'success' => false,
                'error' => 'Champs manquants'
            ], 400);
        }

        try {
            $this->panierService->modifierQuantite(
                $data['panierId'],
                $data['produitId'],
                $data['quantite']
            );

            return $this->json([
                'success' => true,
                'message' => 'Quantité modifiée'
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    #[Route('/{id}', methods: ['GET'])]
    public function getPanier(int $id): JsonResponse
    {
        try {
            $panier = $this->panierService->getPanier($id);

            return $this->json([
                'success' => true,
                'data' => $panier
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 404);
        }
    }
}