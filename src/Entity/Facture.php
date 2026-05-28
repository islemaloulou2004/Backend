<?php

namespace App\Entity;

use App\Repository\FactureRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FactureRepository::class)]
class Facture
{
    // =====================================================
    // ID
    // =====================================================

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // =====================================================
    // NUMERO FACTURE
    // =====================================================

    #[ORM\Column(length: 100, unique: true)]
    private ?string $numeroFacture = null;

    // =====================================================
    // DATE FACTURE
    // =====================================================

    #[ORM\Column]
    private ?\DateTimeImmutable $dateFacture = null;

    // =====================================================
    // DATE ECHEANCE
    // =====================================================

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dateEcheance = null;

    // =====================================================
    // MONTANT HT
    // =====================================================

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $montantHT = '0.00';

    // =====================================================
    // MONTANT TTC
    // =====================================================

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $montantTTC = '0.00';

    // =====================================================
    // MONTANT TVA
    // =====================================================

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $montantTVA = '0.00';

    // =====================================================
    // TAUX TVA
    // =====================================================

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2)]
    private ?string $tauxTVA = '19.00';

    // =====================================================
    // STATUT
    // =====================================================

    #[ORM\Column(length: 50)]
    private ?string $statut = 'non_payee';

    // =====================================================
    // TYPE FACTURE
    // =====================================================

    #[ORM\Column(length: 50)]
    private ?string $typeFacture = 'vente';

    // =====================================================
    // NOTES
    // =====================================================

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $notes = null;

    // =====================================================
    // CREATED AT
    // =====================================================

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    // =====================================================
    // UPDATED AT
    // =====================================================

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    // =====================================================
    // RELATION COMMANDE
    // =====================================================

    #[ORM\ManyToOne(targetEntity: Commande::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Commande $commande = null;

    // =====================================================
    // RELATION CLIENT
    // =====================================================

    #[ORM\ManyToOne(targetEntity: Client::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    // =====================================================
    // CONSTRUCTOR
    // =====================================================

    public function __construct()
    {
        $this->dateFacture = new \DateTimeImmutable();
        $this->createdAt = new \DateTimeImmutable();
        $this->numeroFacture = 'FAC-' . date('Y-m-d') . '-' . uniqid();
    }

    // =====================================================
    // GET ID
    // =====================================================

    public function getId(): ?int
    {
        return $this->id;
    }

    // =====================================================
    // GET / SET NUMERO FACTURE
    // =====================================================

    public function getNumeroFacture(): ?string
    {
        return $this->numeroFacture;
    }

    public function setNumeroFacture(string $numeroFacture): static
    {
        $this->numeroFacture = $numeroFacture;
        return $this;
    }

    // =====================================================
    // GET / SET DATE FACTURE
    // =====================================================

    public function getDateFacture(): ?\DateTimeImmutable
    {
        return $this->dateFacture;
    }

    public function setDateFacture(\DateTimeImmutable $dateFacture): static
    {
        $this->dateFacture = $dateFacture;
        return $this;
    }

    // =====================================================
    // GET / SET DATE ECHEANCE
    // =====================================================

    public function getDateEcheance(): ?\DateTimeImmutable
    {
        return $this->dateEcheance;
    }

    public function setDateEcheance(?\DateTimeImmutable $dateEcheance): static
    {
        $this->dateEcheance = $dateEcheance;
        return $this;
    }

    // =====================================================
    // GET / SET MONTANT HT
    // =====================================================

    public function getMontantHT(): ?string
    {
        return $this->montantHT;
    }

    public function setMontantHT(string $montantHT): static
    {
        $this->montantHT = $montantHT;
        return $this;
    }

    // =====================================================
    // GET / SET MONTANT TTC
    // =====================================================

    public function getMontantTTC(): ?string
    {
        return $this->montantTTC;
    }

    public function setMontantTTC(string $montantTTC): static
    {
        $this->montantTTC = $montantTTC;
        return $this;
    }

    // =====================================================
    // GET / SET MONTANT TVA
    // =====================================================

    public function getMontantTVA(): ?string
    {
        return $this->montantTVA;
    }

    public function setMontantTVA(string $montantTVA): static
    {
        $this->montantTVA = $montantTVA;
        return $this;
    }

    // =====================================================
    // GET / SET TAUX TVA
    // =====================================================

    public function getTauxTVA(): ?string
    {
        return $this->tauxTVA;
    }

    public function setTauxTVA(string $tauxTVA): static
    {
        $this->tauxTVA = $tauxTVA;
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
    // GET / SET TYPE FACTURE
    // =====================================================

    public function getTypeFacture(): ?string
    {
        return $this->typeFacture;
    }

    public function setTypeFacture(string $typeFacture): static
    {
        $this->typeFacture = $typeFacture;
        return $this;
    }

    // =====================================================
    // GET / SET NOTES
    // =====================================================

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;
        return $this;
    }

    // =====================================================
    // GET / SET CREATED AT
    // =====================================================

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    // =====================================================
    // GET / SET UPDATED AT
    // =====================================================

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    // =====================================================
    // GET / SET COMMANDE
    // =====================================================

    public function getCommande(): ?Commande
    {
        return $this->commande;
    }

    public function setCommande(?Commande $commande): static
    {
        $this->commande = $commande;
        return $this;
    }

    // =====================================================
    // GET / SET CLIENT
    // =====================================================

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;
        return $this;
    }

    // =====================================================
    // CALCULER MONTANTS
    // =====================================================

    public function calculerMontants(): void
    {
        $ht = (float) $this->montantHT;
        $taux = (float) $this->tauxTVA;
        
        $tva = $ht * ($taux / 100);
        $ttc = $ht + $tva;
        
        $this->montantTVA = (string) number_format($tva, 2, '.', '');
        $this->montantTTC = (string) number_format($ttc, 2, '.', '');
    }
}
