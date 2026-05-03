<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Repository\CommandeRepository;
use App\Repository\PanierRepository;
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

    // ✅ CREATE (panier ➜ commande)
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        PanierRepository $panierRepository
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        if (!isset($data['panierId'])) {
            return $this->json(['error' => 'panierId required'], 400);
        }

        $panier = $panierRepository->find($data['panierId']);

        if (!$panier) {
            return $this->json(['error' => 'Panier not found'], 404);
        }

        if ($panier->getLignePaniers()->isEmpty()) {
            return $this->json(['error' => 'Panier vide'], 400);
        }

        // 🔥 créer commande
        $commande = new Commande();
        $commande->setClient($panier->getClient());
        $commande->setStatutCommande('en_cours');
        $commande->setMontantTotal($panier->getTotal());

        $this->em->persist($commande);

        // 🔥 copier lignes panier ➜ commande
        foreach ($panier->getLignePaniers() as $lignePanier) {

            $ligneCommande = new LigneCommande();
            $ligneCommande->setCommande($commande);
            $ligneCommande->setProduit($lignePanier->getProduit());
            $ligneCommande->setQuantite($lignePanier->getQuantite());
            $ligneCommande->setPrix($lignePanier->getProduit()->getPrix());

            $this->em->persist($ligneCommande);
        }

        // 🔥 vider panier
        $panier->viderPanier();

        $this->em->flush();

        return $this->json([
            'message' => 'Commande créée',
            'id' => $commande->getId(),
            'total' => $commande->getMontantTotal()
        ], 201);
    }

    // ✅ DETAILS (IMPORTANT)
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
                'produit_nom' => $produit?->getNom(),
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