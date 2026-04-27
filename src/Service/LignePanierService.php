<?php

namespace App\Service;

use App\Entity\LignePanier;
use App\Entity\Panier;
use App\Entity\Produit;
use App\Repository\LignePanierRepository;
use Doctrine\ORM\EntityManagerInterface;

class LignePanierService
{
    public function __construct(
        private EntityManagerInterface $em,
        private LignePanierRepository $lignePanierRepository
    ) {}

    // 🔥 Ajouter ou mettre à jour une ligne panier
    public function ajouterOuIncrementer(Panier $panier, Produit $produit, int $quantite = 1): LignePanier
    {
        $ligne = $this->lignePanierRepository
            ->findByPanierAndProduit($panier, $produit);

        if ($ligne) {
            // ✔ produit déjà existe → on augmente quantité
            $ligne->setQuantite($ligne->getQuantite() + $quantite);
        } else {
            // ✔ nouvelle ligne
            $ligne = new LignePanier();
            $ligne->setPanier($panier);
            $ligne->setProduit($produit);
            $ligne->setQuantite($quantite);
            $ligne->setPrix($produit->getPrix());

            $this->em->persist($ligne);
        }

        $this->em->flush();

        return $ligne;
    }

    // 🔥 Modifier quantité
    public function modifierQuantite(LignePanier $ligne, int $quantite): LignePanier
    {
        if ($quantite <= 0) {
            $this->em->remove($ligne);
        } else {
            $ligne->setQuantite($quantite);
        }

        $this->em->flush();

        return $ligne;
    }

    // 🔥 Supprimer ligne panier
    public function supprimer(LignePanier $ligne): void
    {
        $this->em->remove($ligne);
        $this->em->flush();
    }

    // 🔥 Calcul total d’une ligne
    public function calculTotalLigne(LignePanier $ligne): float
    {
        return $ligne->getPrix() * $ligne->getQuantite();
    }
}