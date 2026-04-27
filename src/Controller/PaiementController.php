<?php

namespace App\Controller;

use App\Entity\Paiement;
use App\Repository\PaiementRepository;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/paiements')]
class PaiementController extends AbstractController
{
    public function __construct(
        private PaiementRepository $paiementRepository,
        private CommandeRepository $commandeRepository,
        private EntityManagerInterface $entityManager
    ) {}

    // ✅ GET ALL
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $paiements = $this->paiementRepository->findAll();
        $data = [];

        foreach ($paiements as $p) {
            $data[] = [
                'id' => $p->getId(),
                'montant' => $p->getMontant(),
                'modePaiement' => $p->getModePaiement(),
                'commande' => $p->getCommande()?->getId()
            ];
        }

        return new JsonResponse($data);
    }

    // ✅ GET ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $paiement = $this->paiementRepository->find($id);

        if (!$paiement) {
            return new JsonResponse(['error' => 'Paiement not found'], 404);
        }

        return new JsonResponse([
            'id' => $paiement->getId(),
            'montant' => $paiement->getMontant(),
            'modePaiement' => $paiement->getModePaiement(),
            'commande' => $paiement->getCommande()?->getId()
        ]);
    }

    // 🔥 CREATE (IMPORTANT)
    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // ✅ validation
        if (!isset($data['commande'], $data['montant'])) {
            return new JsonResponse(['error' => 'commande and montant required'], 400);
        }

        $commande = $this->commandeRepository->find($data['commande']);

        if (!$commande) {
            return new JsonResponse(['error' => 'Commande not found'], 404);
        }

        $paiement = new Paiement();

        // 🔥 CORRECTION CRITIQUE
        $paiement->setCommande($commande);

        $paiement->setMontant((float)$data['montant']);
        $paiement->setModePaiement($data['modePaiement'] ?? 'carte');

        $this->entityManager->persist($paiement);
        $this->entityManager->flush();

        return new JsonResponse([
            'id' => $paiement->getId(),
            'message' => 'Paiement créé avec succès'
        ], Response::HTTP_CREATED);
    }

    // ✅ UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $paiement = $this->paiementRepository->find($id);

        if (!$paiement) {
            return new JsonResponse(['error' => 'Paiement not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['montant'])) {
            $paiement->setMontant((float)$data['montant']);
        }

        if (isset($data['modePaiement'])) {
            $paiement->setModePaiement($data['modePaiement']);
        }

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Paiement updated']);
    }

    // ✅ DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $paiement = $this->paiementRepository->find($id);

        if (!$paiement) {
            return new JsonResponse(['error' => 'Paiement not found'], 404);
        }

        $this->entityManager->remove($paiement);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Paiement deleted']);
    }
}