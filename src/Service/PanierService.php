<?php

namespace App\Service;

use App\Entity\Panier;
use App\Entity\LignePanier;
use App\Repository\PanierRepository;
use App\Repository\ProduitRepository;
use App\Repository\LignePanierRepository;
use Doctrine\ORM\EntityManagerInterface;

class PanierService
{
    public function getAll(): array
   {
    return $this->panierRepository->findAll();
   }
    public function __construct(
        private EntityManagerInterface $em,
        private ProduitRepository $produitRepository,
        private PanierRepository $panierRepository,
        private LignePanierRepository $lignePanierRepository
    ) {}
    public function create(): Panier
   {
    $panier = new Panier();
    $panier->setDateCreation(new \DateTime());

    $this->em->persist($panier);
    $this->em->flush();

    return $panier;
    }
    // ✅ 1. Ajouter produit
    public function ajouterProduit(int $panierId, int $produitId, int $quantite = 1): Panier
    {
        $panier = $this->panierRepository->find($panierId);
        $produit = $this->produitRepository->find($produitId);

        if (!$panier || !$produit) {
            throw new \Exception("Panier ou produit introuvable");
        }

        // vérifier si ligne existe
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

    // ✅ 2. Supprimer produit
    public function supprimerProduit(int $panierId, int $produitId): void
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

        if (!$ligne) {
            throw new \Exception("Produit non présent dans le panier");
        }

        $this->em->remove($ligne);
        $this->em->flush();
    }

    // ✅ 3. Modifier quantité
    public function modifierQuantite(int $panierId, int $produitId, int $quantite): void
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

        if (!$ligne) {
            throw new \Exception("Produit non présent dans le panier");
        }

        $ligne->setQuantite($quantite);
        $this->em->flush();
    }

    // ✅ 4. Afficher panier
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