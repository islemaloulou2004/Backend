<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Repository\CommandeRepository;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/commandes')]
class CommandeController extends AbstractController
{
    public function __construct(
        private CommandeRepository $commandeRepository,
        private ClientRepository $clientRepository,
        private EntityManagerInterface $em
    ) {}

    // ✅ GET ALL
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $data = [];

        foreach ($this->commandeRepository->findAll() as $c) {
            $data[] = [
                'id' => $c->getId(),
                'montantTotal' => $c->getMontantTotal(),
                'statut' => $c->getStatutCommande(),
                'client' => $c->getClient()?->getId()
            ];
        }

        return $this->json($data);
    }

    // ✅ GET ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $c = $this->commandeRepository->find($id);

        if (!$c) {
            return $this->json(['error' => 'Commande not found'], 404);
        }

        return $this->json([
            'id' => $c->getId(),
            'montantTotal' => $c->getMontantTotal(),
            'statut' => $c->getStatutCommande(),
            'client' => $c->getClient()?->getId()
        ]);
    }

    // ✅ CREATE
    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['client'])) {
            return $this->json(['error' => 'client required'], 400);
        }

        $client = $this->clientRepository->find($data['client']);

        if (!$client) {
            return $this->json(['error' => 'Client not found'], 404);
        }

        $commande = new Commande();
        $commande->setClient($client);
        $commande->setStatutCommande('en_attente');

        $this->em->persist($commande);
        $this->em->flush();

        return $this->json(['id' => $commande->getId()], 201);
    }

    // ✅ UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $c = $this->commandeRepository->find($id);

        if (!$c) {
            return $this->json(['error' => 'Commande not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['statutCommande'])) {
            $c->setStatutCommande($data['statutCommande']);
        }

        $this->em->flush();

        return $this->json(['message' => 'updated']);
    }

    // ✅ DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $c = $this->commandeRepository->find($id);

        if (!$c) {
            return $this->json(['error' => 'Commande not found'], 404);
        }

        $this->em->remove($c);
        $this->em->flush();

        return $this->json(['message' => 'deleted']);
    }

    // 🔥 DETAILS (IMPORTANT)
    #[Route('/{id}/details', methods: ['GET'])]
    public function details(int $id): JsonResponse
    {
        $commande = $this->commandeRepository->find($id);

        if (!$commande) {
            return $this->json(['error' => 'Commande not found'], 404);
        }

        $lignes = [];

        foreach ($commande->getLignesCommande() as $ligne) {
            $produit = $ligne->getProduit();

            $lignes[] = [
                'id' => $ligne->getId(),
                'produit_id' => $produit?->getId(),
                'produit_nom' => method_exists($produit, 'getNom') ? $produit->getNom() : null,
                'quantite' => $ligne->getQuantite(),
                'prix' => $ligne->getPrix(),
                'total' => $ligne->getQuantite() * $ligne->getPrix()
            ];
        }

        return $this->json([
            'id' => $commande->getId(),
            'montantTotal' => $commande->getMontantTotal(),
            'statut' => $commande->getStatutCommande(),
            'client' => $commande->getClient()?->getId(),
            'lignes' => $lignes
        ]);
    }
}