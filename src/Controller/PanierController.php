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
    public function __construct(
        private PanierService $panierService
    ) {}

    // ✅ GET ALL
    #[Route('', methods: ['GET'])]
    public function getAll(): JsonResponse
    {
        return $this->json($this->panierService->getAll());
    }

    // ✅ CREATE PANIER
    #[Route('/create', methods: ['POST'])]
public function create(Request $request): JsonResponse
{
    $data = json_decode($request->getContent(), true);

    if (!isset($data['clientId'])) {
        return $this->json(['error' => 'clientId manquant'], 400);
    }

    $panier = $this->panierService->create($data['clientId']);

    return $this->json([
        'success' => true,
        'panier_id' => $panier->getId()
    ]);
}

    // ✅ ajouter PANIER
    #[Route('/ajouter', methods: ['POST'])]
    public function ajouterProduit(Request $request): JsonResponse
    {
    $data = json_decode($request->getContent(), true);

    dd($data); // ✅ ici c’est correct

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
            'message' => 'Produit ajouté',
            'panier_id' => $panier->getId()
        ]);

    } catch (\Exception $e) {
        return $this->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 400);
    }
}
}