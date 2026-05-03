<?php

namespace App\Controller;

use App\Repository\PaiementRepository;
use App\Service\PaiementService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/paiements')]
class PaiementController extends AbstractController
{
    public function __construct(
        private PaiementRepository $paiementRepository,
        private EntityManagerInterface $em
    ) {}

    // GET ALL
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $data = [];

        foreach ($this->paiementRepository->findAll() as $p) {
            $data[] = [
                'id' => $p->getId(),
                'montant' => $p->getMontant(),
                'modePaiement' => $p->getModePaiement(),
                'commande' => $p->getCommande()?->getId()
            ];
        }

        return $this->json($data);
    }

    // GET ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $p = $this->paiementRepository->find($id);

        if (!$p) {
            return $this->json(['error' => 'Paiement not found'], 404);
        }

        return $this->json([
            'id' => $p->getId(),
            'montant' => $p->getMontant(),
            'modePaiement' => $p->getModePaiement(),
            'commande' => $p->getCommande()?->getId()
        ]);
    }

    // CREATE
    #[Route('', methods: ['POST'])]
    public function create(Request $request, PaiementService $paiementService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['commande'])) {
            return $this->json(['error' => 'commande required'], 400);
        }

        try {
            $paiement = $paiementService->payerCommande(
                $data['commande'],
                $data['modePaiement'] ?? 'carte'
            );

            return $this->json([
                'message' => 'Paiement effectué',
                'id' => $paiement->getId(),
                'montant' => $paiement->getMontant(),
                'commande' => $paiement->getCommande()?->getId()
            ], 201);

        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
    }

    // UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $p = $this->paiementRepository->find($id);

        if (!$p) {
            return $this->json(['error' => 'Paiement not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['modePaiement'])) {
            $p->setModePaiement($data['modePaiement']);
        }

        $this->em->flush();

        return $this->json(['message' => 'Paiement updated']);
    }

    // DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $p = $this->paiementRepository->find($id);

        if (!$p) {
            return $this->json(['error' => 'Paiement not found'], 404);
        }

        $this->em->remove($p);
        $this->em->flush();

        return $this->json(['message' => 'Paiement deleted']);
    }
}