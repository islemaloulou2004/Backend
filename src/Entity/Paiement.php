<?php
 
namespace App\Entity;
 
use App\Repository\PaiementRepository;
use Doctrine\ORM\Mapping as ORM;
 
#[ORM\Entity(repositoryClass: PaiementRepository::class)]
class Paiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
 
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $montant = null;
 
    #[ORM\Column(length: 50)]
    private ?string $modePaiement = null;
 
    #[ORM\OneToOne(inversedBy: 'paiement', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: "commande_id", referencedColumnName: "id", nullable: false)]
    private ?Commande $commande = null;
 
    public function getId(): ?int { return $this->id; }
 
    public function getMontant(): ?string { return $this->montant; }
    public function setMontant(string $m): static { $this->montant = $m; return $this; }
 
    public function getModePaiement(): ?string { return $this->modePaiement; }
    public function setModePaiement(string $m): static { $this->modePaiement = $m; return $this; }
 
    public function getCommande(): ?Commande { return $this->commande; }
    public function setCommande(?Commande $c): static { $this->commande = $c; return $this; }
 
    public function effectuerPaiement(): bool { return true; }
    public function annulerPaiement(): bool { return true; }
    public function verifierPaiement(): bool { return true; }
}