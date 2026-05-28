<?php

namespace App\Entity;

use App\Repository\LigneCommandeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LigneCommandeRepository::class)]
class LigneCommande
{
    // =========================
    // ID
    // =========================

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // =========================
    // COMMANDE
    // =========================

    #[ORM\ManyToOne(
        targetEntity: Commande::class,
        inversedBy: 'ligneCommandes'
    )]

    #[ORM\JoinColumn(
        nullable: false,
        onDelete: "CASCADE"
    )]

    private ?Commande $commande = null;

    // =========================
    // PRODUIT
    // =========================

    #[ORM\ManyToOne(
        targetEntity: Produit::class
    )]

    #[ORM\JoinColumn(
        nullable: false
    )]

    private ?Produit $produit = null;

    // =========================
    // QUANTITE
    // =========================

    #[ORM\Column]
    private ?int $quantite = 1;

    // =========================
    // PRIX UNITAIRE
    // =========================

    #[ORM\Column(
        type: 'decimal',
        precision: 10,
        scale: 2
    )]

    private ?string $prixUnitaire = '0.00';

    // =========================
    // SOUS TOTAL
    // =========================

    #[ORM\Column(
        type: 'decimal',
        precision: 10,
        scale: 2
    )]

    private ?string $sousTotal = '0.00';

    // =========================
    // GET ID
    // =========================

    public function getId(): ?int
    {
        return $this->id;
    }

    // =========================
    // COMMANDE
    // =========================

    public function getCommande(): ?Commande
    {
        return $this->commande;
    }

    public function setCommande(
        ?Commande $commande
    ): static {

        $this->commande = $commande;

        return $this;
    }

    // =========================
    // PRODUIT
    // =========================

    public function getProduit(): ?Produit
    {
        return $this->produit;
    }

    public function setProduit(
        ?Produit $produit
    ): static {

        $this->produit = $produit;

        // Remplir prix automatiquement
        if ($produit) {

            $this->prixUnitaire =
                $produit->getPrix();

            $this->calculerSousTotal();
        }

        return $this;
    }

    // =========================
    // QUANTITE
    // =========================

    public function getQuantite(): ?int
    {
        return $this->quantite;
    }

    public function setQuantite(
        int $quantite
    ): static {

        $this->quantite = $quantite;

        $this->calculerSousTotal();

        return $this;
    }

    // =========================
    // PRIX UNITAIRE
    // =========================

    public function getPrixUnitaire(): ?string
    {
        return $this->prixUnitaire;
    }

    public function setPrixUnitaire(
        string $prixUnitaire
    ): static {

        $this->prixUnitaire =
            $prixUnitaire;

        $this->calculerSousTotal();

        return $this;
    }

    // =========================
    // SOUS TOTAL
    // =========================

    public function getSousTotal(): ?string
    {
        return $this->sousTotal;
    }

    public function setSousTotal(
        string $sousTotal
    ): static {

        $this->sousTotal = $sousTotal;

        return $this;
    }

    // =========================
    // CALCUL SOUS TOTAL
    // =========================

    public function calculerSousTotal(): void
    {
        $this->sousTotal =
            (string) (
                $this->quantite
                *
                $this->prixUnitaire
            );
    }
}