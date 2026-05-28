<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Repository\CommandeRepository;
use App\Service\NotificationService;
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
        private EntityManagerInterface $em,
        private NotificationService $notificationService
    ) {}

    // ✅ GET ALL
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $data = [];

        foreach ($this->commandeRepository->findAll() as $c) {
            // Exclude paniers from admin order list
            if ($c->getStatutCommande() === 'En panier') {
                continue;
            }

            $data[] = [
                'id' => $c->getId(),
                'montantTotal' => $c->getMontantTotal(),
                'statut' => $c->getStatutCommande(),
                'client' => $c->getClient()?->getId(),
                'reference' => $c->getReference(),
                'dateCommande' => $c->getDateCommande()?->format('Y-m-d H:i:s')
            ];
        }

        return $this->json(['commandes' => $data]);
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
        Request $request
    ): JsonResponse {
        try {
            $user = $this->getUser();
            
            if (!$user) {
                return $this->json(['error' => 'User not authenticated'], 401);
            }
            
            $panier = $this->commandeRepository->findOneBy([
                'client' => $user,
                'statutCommande' => 'En panier'
            ]);

            if (!$panier) {
                return $this->json(['error' => 'Panier not found'], 404);
            }

            if ($panier->getClient() === null) {
                return $this->json(['error' => 'Panier has no client'], 400);
            }

            if ($panier->getLigneCommandes()->isEmpty()) {
                return $this->json(['error' => 'Panier vide'], 400);
            }

            // 🔥 créer commande
            $commande = new Commande();
            $commande->setClient($panier->getClient());
            $commande->setStatutCommande('en_cours');
            $commande->setMontantTotal($panier->getMontantTotal());

            $this->em->persist($commande);

            // 🔥 copier lignes panier ➜ commande
            foreach ($panier->getLigneCommandes() as $lignePanier) {
                if ($lignePanier->getProduit() === null) {
                    continue;
                }

                $ligneCommande = new LigneCommande();
                $ligneCommande->setCommande($commande);
                $ligneCommande->setProduit($lignePanier->getProduit());
                $ligneCommande->setQuantite($lignePanier->getQuantite());
                $ligneCommande->setPrixUnitaire($lignePanier->getPrixUnitaire());

                $this->em->persist($ligneCommande);
            }

            // 🔥 vider panier
            $panier->viderCommande();

            $this->em->flush();

            return $this->json([
                'message' => 'Commande créée',
                'id' => $commande->getId(),
                'total' => $commande->getMontantTotal()
            ], 201);
        } catch (\Exception $e) {
            return $this->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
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

        foreach ($commande->getLigneCommandes() as $ligne) {
            $produit = $ligne->getProduit();

            $lignes[] = [
                'id' => $ligne->getId(),
                'produit_id' => $produit?->getId(),
                'produit_nom' => $produit?->getNom(),
                'quantite' => $ligne->getQuantite(),
                'prix' => $ligne->getPrixUnitaire(),
                'total' => $ligne->getQuantite() * $ligne->getPrixUnitaire()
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

    // ✅ ACCEPT ORDER
    #[Route('/{id}/accept', methods: ['PUT'])]
    public function accept(int $id): JsonResponse
    {
        $commande = $this->commandeRepository->find($id);

        if (!$commande) {
            return $this->json(['error' => 'Commande not found'], 404);
        }

        $commande->setStatutCommande('en_cours');
        $this->em->flush();

        // Envoyer notification au client
        if ($commande->getClient()) {
            $this->notificationService->notifyOrderAccepted(
                $commande->getClient(),
                $commande->getReference()
            );
        }

        return $this->json([
            'message' => 'Commande acceptée',
            'reference' => $commande->getReference()
        ]);
    }

    // ✅ REJECT ORDER
    #[Route('/{id}/reject', methods: ['PUT'])]
    public function reject(int $id, Request $request): JsonResponse
    {
        $commande = $this->commandeRepository->find($id);

        if (!$commande) {
            return $this->json(['error' => 'Commande not found'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $motif = $data['motif'] ?? 'Commande refusée';

        $commande->setStatutCommande('annulee');
        $this->em->flush();

        // Envoyer notification au client
        if ($commande->getClient()) {
            $this->notificationService->notifyOrderRejected(
                $commande->getClient(),
                $commande->getReference(),
                $motif
            );
        }

        return $this->json([
            'message' => 'Commande refusée',
            'reference' => $commande->getReference()
        ]);
    }

    // ✅ ORDER RECEIVED
    #[Route('/{id}/received', methods: ['PUT'])]
    public function received(int $id): JsonResponse
    {
        $commande = $this->commandeRepository->find($id);

        if (!$commande) {
            return $this->json(['error' => 'Commande not found'], 404);
        }

        $commande->setStatutCommande('livree');
        $this->em->flush();

        // Envoyer notification au client
        if ($commande->getClient()) {
            $this->notificationService->notifyOrderReceived(
                $commande->getClient(),
                $commande->getReference()
            );
        }

        return $this->json([
            'message' => 'Commande marquée comme reçue',
            'reference' => $commande->getReference()
        ]);
    }

    // ✅ UPDATE STATUS
    #[Route('/{id}/status', methods: ['PUT'])]
    public function updateStatus(int $id, Request $request): JsonResponse
    {
        $commande = $this->commandeRepository->find($id);

        if (!$commande) {
            return $this->json(['error' => 'Commande not found'], 404);
        }

        $data = json_decode($request->getContent(), true);
        $statut = $data['statut'] ?? null;

        if (!$statut) {
            return $this->json(['error' => 'Statut requis'], 400);
        }

        $commande->setStatutCommande($statut);
        $this->em->flush();

        // Envoyer notification au client pour certains statuts
        if ($commande->getClient() && in_array($statut, ['en_cours', 'expediee', 'livree', 'annulee'])) {
            $this->notificationService->notifyOrderStatusUpdate(
                $commande->getClient(),
                $commande->getReference(),
                $statut
            );
        }

        return $this->json([
            'message' => 'Statut mis à jour',
            'statut' => $statut
        ]);
    }
}