<?php

namespace App\Controller;

use App\Entity\Panier;
use App\Entity\LignePanier;
use App\Repository\PanierRepository;
use App\Repository\ProduitRepository;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/paniers')]
class PanierController extends AbstractController
{
    // ✅ CREATE PANIER
    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        ClientRepository $clientRepository
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        if (!isset($data['clientId'])) {
            return $this->json(['error' => 'clientId manquant'], 400);
        }

        $client = $clientRepository->find($data['clientId']);

        if (!$client) {
            return $this->json(['error' => 'Client non trouvé'], 404);
        }

        $panier = new Panier();
        $panier->setClient($client);

        $em->persist($panier);
        $em->flush();

        return $this->json([
            'message' => 'Panier créé',
            'id' => $panier->getId()
        ], 201);
    }

    // ✅ GET PANIER (SHOW)
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, PanierRepository $repo): JsonResponse
    {
        $panier = $repo->find($id);

        if (!$panier) {
            return $this->json(['error' => 'Panier non trouvé'], 404);
        }

        $produits = [];

        foreach ($panier->getLignePaniers() as $ligne) {
            $produits[] = [
                'produitId' => $ligne->getProduit()->getId(),
                'produitNom' => $ligne->getProduit()->getNom(),
                'quantite' => $ligne->getQuantite(),
                'prix' => $ligne->getProduit()->getPrix(),
                'total' => $ligne->getQuantite() * $ligne->getProduit()->getPrix()
            ];
        }

        return $this->json([
            'id' => $panier->getId(),
            'clientId' => $panier->getClient()?->getId(),
            'total' => $panier->getTotal(),
            'produits' => $produits
        ]);
    }

    // ✅ ADD PRODUIT AU PANIER
    #[Route('/{id}/produits', methods: ['POST'])]
    public function addProduit(
        int $id,
        Request $request,
        PanierRepository $panierRepository,
        ProduitRepository $produitRepository,
        EntityManagerInterface $em
    ): JsonResponse {

        $panier = $panierRepository->find($id);

        if (!$panier) {
            return $this->json(['error' => 'Panier non trouvé'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['produitId']) || !isset($data['quantite'])) {
            return $this->json(['error' => 'produitId ou quantite manquant'], 400);
        }

        $produit = $produitRepository->find($data['produitId']);

        if (!$produit) {
            return $this->json(['error' => 'Produit non trouvé'], 404);
        }

        $ligne = new LignePanier();
        $ligne->setPanier($panier);
        $ligne->setProduit($produit);
        $ligne->setQuantite($data['quantite']);

        $em->persist($ligne);

        $panier->addLignePanier($ligne);
        $panier->calculerTotal();

        $em->flush();

        return $this->json([
            'message' => 'Produit ajouté',
            'total' => $panier->getTotal()
        ]);
    }
}