<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Repository\CommandeRepository;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/panier')]
class PanierController extends AbstractController
{
    #[Route('', methods: ['GET'], name: 'app_panier_get')]
    public function getPanier(CommandeRepository $repo): JsonResponse
    {
        try {
            $user = $this->getUser();

            if (!$user) {
                return $this->json([
                    'items' => [],
                    'total' => 0,
                    'is_digital_only' => false
                ]);
            }

            $panier = $repo->findOneBy([
                'client' => $user,
                'statutCommande' => 'En panier'
            ]);

            if (!$panier) {
                return $this->json([
                    'items' => [],
                    'total' => 0,
                    'is_digital_only' => false
                ]);
            }

            $items = [];
            $isDigitalOnly = true;

            foreach ($panier->getLigneCommandes() as $ligne) {
                if ($ligne->getProduit()) {
                    $items[] = [
                        'id' => $ligne->getId(),
                        'product_id' => $ligne->getProduit()->getId(),
                        'quantity' => $ligne->getQuantite(),
                        'sub_total' => (float) $ligne->getPrixUnitaire() * $ligne->getQuantite(),
                        'product' => [
                            'id' => $ligne->getProduit()->getId(),
                            'name' => $ligne->getProduit()->getNom(),
                            'price' => (float) $ligne->getProduit()->getPrix(),
                            'sale_price' => (float) $ligne->getProduit()->getPrix(),
                            'product_thumbnail' => [
                                'original_url' => $ligne->getProduit()->getImageUrl()
                            ],
                            'slug' => $ligne->getProduit()->getSlug(),
                            'quantity' => $ligne->getProduit()->getStock(),
                            'product_type' => $ligne->getProduit()->getType() === 'digital' ? 'digital' : 'physical'
                        ],
                        'variation' => null,
                        'variation_id' => null,
                        'wholesale_price' => null
                    ];

                    if ($ligne->getProduit()->getType() !== 'digital') {
                        $isDigitalOnly = false;
                    }
                }
            }

            return $this->json([
                'items' => $items,
                'total' => (float) $panier->getMontantTotal(),
                'is_digital_only' => $isDigitalOnly,
                'panierId' => $panier->getId()
            ]);
        } catch (\Exception $e) {
            return $this->json([
                'error' => 'Error fetching cart: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    #[Route('', methods: ['POST'], name: 'app_panier_add')]
    public function addToPanier(
        Request $request,
        CommandeRepository $repo,
        EntityManagerInterface $em,
        ProduitRepository $produitRepository
    ): JsonResponse {
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['error' => 'User not authenticated'], 401);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['product_id'])) {
            return $this->json(['error' => 'Product ID is required'], 400);
        }

        $panier = $repo->findOneBy([
            'client' => $user,
            'statutCommande' => 'En panier'
        ]);

        if (!$panier) {
            $panier = new Commande();
            $panier->setClient($user);
            $panier->setStatutCommande('En panier');
            $em->persist($panier);
        }

        $produit = $produitRepository->find($data['product_id']);

        if (!$produit) {
            return $this->json(['error' => 'Product not found'], 404);
        }

        $quantite = $data['quantity'] ?? 1;

        $existingLigne = null;
        foreach ($panier->getLigneCommandes() as $ligne) {
            if ($ligne->getProduit()->getId() === $produit->getId()) {
                $existingLigne = $ligne;
                break;
            }
        }

        if ($existingLigne) {
            $existingLigne->setQuantite($existingLigne->getQuantite() + $quantite);
            $existingLigne->setPrixUnitaire($produit->getPrix());
        } else {
            $ligne = new LigneCommande();
            $ligne->setCommande($panier);
            $ligne->setProduit($produit);
            $ligne->setQuantite($quantite);
            $ligne->setPrixUnitaire($produit->getPrix());
            $em->persist($ligne);
        }

        $total = 0;
        foreach ($panier->getLigneCommandes() as $ligne) {
            $total += $ligne->getPrixUnitaire() * $ligne->getQuantite();
        }
        $panier->setMontantTotal((string)$total);

        $em->flush();

        return $this->json([
            'message' => 'Product added to cart',
            'total' => (float) $panier->getMontantTotal()
        ]);
    }

    #[Route('/sync', methods: ['POST'], name: 'app_panier_sync')]
    public function syncPanier(
        Request $request,
        CommandeRepository $repo,
        EntityManagerInterface $em,
        ProduitRepository $produitRepository
    ): JsonResponse {
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['error' => 'User not authenticated'], 401);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['items']) || !is_array($data['items'])) {
            return $this->json(['error' => 'Items array is required'], 400);
        }

        $panier = $repo->findOneBy([
            'client' => $user,
            'statutCommande' => 'En panier'
        ]);

        if (!$panier) {
            $panier = new Commande();
            $panier->setClient($user);
            $panier->setStatutCommande('En panier');
            $em->persist($panier);
        }

        foreach ($data['items'] as $item) {
            if (!isset($item['product_id'])) {
                continue;
            }

            $produit = $produitRepository->find($item['product_id']);

            if (!$produit) {
                continue;
            }

            $quantite = $item['quantity'] ?? 1;

            $existingLigne = null;
            foreach ($panier->getLigneCommandes() as $ligne) {
                if ($ligne->getProduit()->getId() === $produit->getId()) {
                    $existingLigne = $ligne;
                    break;
                }
            }

            if ($existingLigne) {
                $existingLigne->setQuantite($existingLigne->getQuantite() + $quantite);
                $existingLigne->setPrixUnitaire($produit->getPrix());
            } else {
                $ligne = new LigneCommande();
                $ligne->setCommande($panier);
                $ligne->setProduit($produit);
                $ligne->setQuantite($quantite);
                $ligne->setPrixUnitaire($produit->getPrix());
                $em->persist($ligne);
            }
        }

        $total = 0;
        foreach ($panier->getLigneCommandes() as $ligne) {
            $total += $ligne->getPrixUnitaire() * $ligne->getQuantite();
        }
        $panier->setMontantTotal((string)$total);

        $em->flush();

        return $this->json([
            'message' => 'Cart synced successfully',
            'total' => (float) $panier->getMontantTotal()
        ]);
    }

    #[Route('/{id}', methods: ['DELETE'], name: 'app_panier_delete')]
    public function deleteFromPanier(
        int $id,
        CommandeRepository $repo,
        EntityManagerInterface $em
    ): JsonResponse {
        $user = $this->getUser();

        if (!$user) {
            return $this->json(['error' => 'User not authenticated'], 401);
        }

        $panier = $repo->findOneBy([
            'client' => $user,
            'statutCommande' => 'En panier'
        ]);

        if (!$panier) {
            return $this->json(['error' => 'Cart not found'], 404);
        }

        $ligneToDelete = null;
        foreach ($panier->getLigneCommandes() as $ligne) {
            if ($ligne->getId() === $id) {
                $ligneToDelete = $ligne;
                break;
            }
        }

        if (!$ligneToDelete) {
            return $this->json(['error' => 'Item not found in cart'], 404);
        }

        $panier->removeLigneCommande($ligneToDelete);
        $em->remove($ligneToDelete);

        $total = 0;
        foreach ($panier->getLigneCommandes() as $ligne) {
            $total += $ligne->getPrixUnitaire() * $ligne->getQuantite();
        }
        $panier->setMontantTotal((string)$total);

        $em->flush();

        return $this->json([
            'message' => 'Item removed from cart',
            'total' => (float) $panier->getMontantTotal()
        ]);
    }
}
