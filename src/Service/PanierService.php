<?php

namespace App\Service;

use App\Entity\Panier;
use App\Entity\LignePanier;
use App\Repository\PanierRepository;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;

class PanierService
{
    public function __construct(
        private PanierRepository $panierRepository,
        private ProduitRepository $produitRepository,
        private EntityManagerInterface $em
    ) {}

    // ✅ GET ALL
    public function getAll()
    {
        return $this->panierRepository->findAll();
    }

    // ✅ GET PANIER
    public function getPanier(int $id)
    {
        $panier = $this->panierRepository->find($id);

        if (!$panier) {
            throw new \Exception("Panier introuvable");
        }

        return $panier;
    }

    // ✅ AJOUT PRODUIT
    public function ajouterProduit(int $panierId, int $produitId, int $quantite = 1): Panier
    {
        $panier = $this->panierRepository->find($panierId);
        $produit = $this->produitRepository->find($produitId);

        if (!$panier) {
            throw new \Exception("Panier introuvable");
        }

        if (!$produit) {
            throw new \Exception("Produit introuvable");
        }

        // 🔥 vérifier si produit déjà dans panier
        foreach ($panier->getLignes() as $ligne) {
            if ($ligne->getProduit()->getId() === $produitId) {
                $ligne->setQuantite($ligne->getQuantite() + $quantite);
                $this->em->flush();
                return $panier;
            }
        }

        // ✅ sinon créer nouvelle ligne
        $ligne = new LignePanier();
        $ligne->setPanier($panier);
        $ligne->setProduit($produit);
        $ligne->setQuantite($quantite);

        $this->em->persist($ligne);
        $this->em->flush();

        return $panier;
    }
}