<?php

namespace App\Entity;

use App\Repository\PaiementRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaiementRepository::class)]
class Paiement
{
    // =====================================================
    // ID
    // =====================================================

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // =====================================================
    // REFERENCE
    // =====================================================

    #[ORM\Column(length: 100, unique: true)]
    private ?string $reference = null;

    // =====================================================
    // MONTANT
    // =====================================================

    #[ORM\Column]
    private ?float $montant = null;

    // =====================================================
    // MODE PAIEMENT
    // =====================================================

    #[ORM\Column(length: 50)]
    private ?string $modePaiement = null;

    // =====================================================
    // STATUT
    // =====================================================

    #[ORM\Column(length: 50)]
    private ?string $statut = 'pending';

    // =====================================================
    // TRANSACTION ID
    // =====================================================

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $transactionId = null;

    // =====================================================
    // DATE PAIEMENT
    // =====================================================

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $datePaiement = null;

    // =====================================================
    // CREATED AT
    // =====================================================

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    // =====================================================
    // RELATION COMMANDE
    // =====================================================

    #[ORM\ManyToOne(targetEntity: Commande::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Commande $commande = null;

    // =====================================================
    // CONSTRUCTOR
    // =====================================================

    public function __construct()
    {
        $this->createdAt =
            new \DateTimeImmutable();

        $this->datePaiement =
            new \DateTimeImmutable();
    }

    // =====================================================
    // GET ID
    // =====================================================

    public function getId(): ?int
    {
        return $this->id;
    }

    // =====================================================
    // GET / SET REFERENCE
    // =====================================================

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    // =====================================================
    // GET / SET MONTANT
    // =====================================================

    public function getMontant(): ?float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    // =====================================================
    // GET / SET MODE PAIEMENT
    // =====================================================

    public function getModePaiement(): ?string
    {
        return $this->modePaiement;
    }

    public function setModePaiement(string $modePaiement): static
    {
        $this->modePaiement = $modePaiement;

        return $this;
    }

    // =====================================================
    // GET / SET STATUT
    // =====================================================

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    // =====================================================
    // GET / SET TRANSACTION ID
    // =====================================================

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function setTransactionId(?string $transactionId): static
    {
        $this->transactionId = $transactionId;

        return $this;
    }

    // =====================================================
    // GET / SET DATE PAIEMENT
    // =====================================================

    public function getDatePaiement(): ?\DateTimeImmutable
    {
        return $this->datePaiement;
    }

    public function setDatePaiement(
        ?\DateTimeImmutable $datePaiement
    ): static
    {
        $this->datePaiement = $datePaiement;

        return $this;
    }

    // =====================================================
    // GET / SET CREATED AT
    // =====================================================

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(
        \DateTimeImmutable $createdAt
    ): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    // =====================================================
    // GET / SET COMMANDE
    // =====================================================

    public function getCommande(): ?Commande
    {
        return $this->commande;
    }

    public function setCommande(
        ?Commande $commande
    ): static
    {
        $this->commande = $commande;

        return $this;
    }
}