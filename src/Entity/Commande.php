<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateCommande = null;

    #[ORM\Column(length: 50)]
    private ?string $statutCommande = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $montantTotal = null;

    #[ORM\Column(length: 50)]
    private ?string $typeCommande = null;

    // ✅ CORRECTION IMPORTANTE (unique + auto)
    #[ORM\Column(length: 100, unique: true)]
    private ?string $reference = null;

    #[ORM\ManyToOne(inversedBy: 'commandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\OneToMany(
        mappedBy: 'commande',
        targetEntity: LigneCommande::class,
        cascade: ['remove'],
        orphanRemoval: true
    )]
    private Collection $lignesCommande;

    #[ORM\OneToOne(mappedBy: 'commande', cascade: ['remove'])]
    private ?Paiement $paiement = null;

    #[ORM\OneToOne(mappedBy: 'commande', cascade: ['remove'])]
    private ?Livraison $livraison = null;

    public function __construct()
    {
        $this->lignesCommande = new ArrayCollection();
        $this->dateCommande = new \DateTime();

        // ✅ valeurs par défaut
        $this->statutCommande = 'en_attente';
        $this->typeCommande = 'standard';
        $this->montantTotal = '0.00';

        // 🔥 FIX ERREUR DUPLICATE
        $this->reference = uniqid('CMD_');
    }

    // ================= BASIC =================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateCommande(): ?\DateTimeInterface
    {
        return $this->dateCommande;
    }

    // ================= CLIENT =================

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;
        return $this;
    }

    // ================= MONTANT =================

    public function getMontantTotal(): ?string
    {
        return $this->montantTotal;
    }

    public function setMontantTotal($montant): static
    {
        $this->montantTotal = (string) $montant;
        return $this;
    }

    // ================= STATUT =================

    public function getStatutCommande(): ?string
    {
        return $this->statutCommande;
    }

    public function setStatutCommande(string $statutCommande): static
    {
        $this->statutCommande = $statutCommande;
        return $this;
    }

    // ================= TYPE =================

    public function getTypeCommande(): ?string
    {
        return $this->typeCommande;
    }

    public function setTypeCommande(string $typeCommande): static
    {
        $this->typeCommande = $typeCommande;
        return $this;
    }

    // ================= REFERENCE =================

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;
        return $this;
    }

    // ================= LIGNES =================

    public function getLignesCommande(): Collection
    {
        return $this->lignesCommande;
    }

    public function addLigneCommande(LigneCommande $ligne): static
    {
        if (!$this->lignesCommande->contains($ligne)) {
            $this->lignesCommande->add($ligne);
            $ligne->setCommande($this);
        }
        return $this;
    }

    public function removeLigneCommande(LigneCommande $ligne): static
    {
        if ($this->lignesCommande->removeElement($ligne)) {
            if ($ligne->getCommande() === $this) {
                $ligne->setCommande(null);
            }
        }
        return $this;
    }

    // ================= CALCUL =================

    public function calculerTotal(): void
    {
        $total = 0;

        foreach ($this->lignesCommande as $ligne) {
            $total += $ligne->getQuantite() * $ligne->getPrix();
        }

        $this->montantTotal = (string) $total;
    }
}