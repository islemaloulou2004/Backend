<?php

namespace App\Controller;

use App\Entity\Livraison;
use App\Repository\LivraisonRepository;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/livraisons')]
class LivraisonController extends AbstractController
{
    public function __construct(
        private LivraisonRepository $livraisonRepository,
        private CommandeRepository $commandeRepository,
        private EntityManagerInterface $entityManager
    ) {}

    // ✅ GET ALL
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $livraisons = $this->livraisonRepository->findAll();
        $data = [];

        foreach ($livraisons as $livraison) {
            $data[] = [
                'id' => $livraison->getId(),
                'statutLivraison' => $livraison->getStatutLivraison(),
                'typeLivraison' => $livraison->getTypeLivraison(),
                'fraisLivraison' => $livraison->getFraisLivraison(),
                'commande' => $livraison->getCommande()?->getId()
            ];
        }

        return new JsonResponse($data);
    }

    // ✅ GET ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $livraison = $this->livraisonRepository->find($id);

        if (!$livraison) {
            return new JsonResponse(['error' => 'Livraison not found'], 404);
        }

        return new JsonResponse([
            'id' => $livraison->getId(),
            'statutLivraison' => $livraison->getStatutLivraison(),
            'typeLivraison' => $livraison->getTypeLivraison(),
            'fraisLivraison' => $livraison->getFraisLivraison(),
            'commande' => $livraison->getCommande()?->getId()
        ]);
    }

    // ✅ CREATE
    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['commande'])) {
            return new JsonResponse(['error' => 'commande required'], 400);
        }

        $commande = $this->commandeRepository->find($data['commande']);

        if (!$commande) {
            return new JsonResponse(['error' => 'Commande not found'], 404);
        }

        $livraison = new Livraison();
        $livraison->setCommande($commande);
        $livraison->setStatutLivraison($data['statutLivraison'] ?? 'en_attente');
        $livraison->setTypeLivraison($data['typeLivraison'] ?? 'standard');
        $livraison->setFraisLivraison($data['fraisLivraison'] ?? 0);

        $this->entityManager->persist($livraison);
        $this->entityManager->flush();

        return new JsonResponse([
            'id' => $livraison->getId(),
            'message' => 'Livraison créée'
        ], 201);
    }

    // ✅ UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $livraison = $this->livraisonRepository->find($id);

        if (!$livraison) {
            return new JsonResponse(['error' => 'Livraison not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['statutLivraison'])) {
            $livraison->setStatutLivraison($data['statutLivraison']);
        }

        if (isset($data['typeLivraison'])) {
            $livraison->setTypeLivraison($data['typeLivraison']);
        }

        if (isset($data['fraisLivraison'])) {
            $livraison->setFraisLivraison($data['fraisLivraison']);
        }

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Livraison updated']);
    }

    // 🔥 DELETE (c’est ça qui te manquait)
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $livraison = $this->livraisonRepository->find($id);

        if (!$livraison) {
            return new JsonResponse(['error' => 'Livraison not found'], 404);
        }

        $this->entityManager->remove($livraison);
        $this->entityManager->flush();

        return new JsonResponse([
            'message' => 'Livraison supprimée avec succès'
        ]);
    }
}