<?php

namespace App\Service;

use App\Entity\Panier;
use App\Entity\LignePanier;
use App\Entity\Client;
use App\Repository\PanierRepository;
use App\Repository\ProduitRepository;
use App\Repository\LignePanierRepository;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;

class PanierService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ProduitRepository $produitRepository,
        private PanierRepository $panierRepository,
        private LignePanierRepository $lignePanierRepository,
        private ClientRepository $clientRepository
    ) {}

    // ✅ GET ALL
    public function getAll(): array
    {
        $paniers = $this->panierRepository->findAll();
        $data = [];

        foreach ($paniers as $panier) {
            $data[] = [
                'id' => $panier->getId(),
                'date' => $panier->getDateCreation()?->format('Y-m-d H:i:s'),
                'client_id' => $panier->getClient()?->getId()
            ];
        }

        return $data;
    }

    // ✅ CREATE PANIER
    public function create(int $clientId): Panier
    {
        $client = $this->clientRepository->find($clientId);

        if (!$client) {
            throw new \Exception("Client introuvable");
        }

        // vérifier si panier existe déjà
        $existingPanier = $this->panierRepository->findOneBy([
            'client' => $client
        ]);

        if ($existingPanier) {
            return $existingPanier;
        }

        $panier = new Panier();
        $panier->setClient($client);

        $this->em->persist($panier);
        $this->em->flush();

        return $panier;
    }

    // ✅ AJOUT PRODUIT
    public function ajouterProduit(int $panierId, int $produitId, int $quantite = 1): Panier
    {
        $panier = $this->panierRepository->find($panierId);
        $produit = $this->produitRepository->find($produitId);

        if (!$panier || !$produit) {
            throw new \Exception("Panier ou produit introuvable");
        }

        $ligne = $this->lignePanierRepository->findOneBy([
            'panier' => $panier,
            'produit' => $produit
        ]);

        if ($ligne) {
            $ligne->setQuantite($ligne->getQuantite() + $quantite);
        } else {
            $ligne = new LignePanier();
            $ligne->setPanier($panier);
            $ligne->setProduit($produit);
            $ligne->setQuantite($quantite);
            $ligne->setPrix($produit->getPrix());

            $this->em->persist($ligne);
        }

        $this->em->flush();

        return $panier;
    }

    // ✅ GET PANIER DETAIL
    public function getPanier(int $panierId): array
    {
        $panier = $this->panierRepository->find($panierId);

        if (!$panier) {
            throw new \Exception("Panier introuvable");
        }

        $lignes = $this->lignePanierRepository->findBy([
            'panier' => $panier
        ]);

        $data = [];
        $total = 0;

        foreach ($lignes as $ligne) {
            $produit = $ligne->getProduit();

            $ligneTotal = $ligne->getPrix() * $ligne->getQuantite();
            $total += $ligneTotal;

            $data[] = [
                'produit_id' => $produit->getId(),
                'nom' => $produit->getNom(),
                'prix' => $ligne->getPrix(),
                'quantite' => $ligne->getQuantite(),
                'total' => $ligneTotal
            ];
        }

        return [
            'panier_id' => $panier->getId(),
            'produits' => $data,
            'total' => $total
        ];
    }
}