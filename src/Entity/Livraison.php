<?php
 
namespace App\Entity;
 
use App\Repository\LivraisonRepository;
use Doctrine\ORM\Mapping as ORM;
 
#[ORM\Entity(repositoryClass: LivraisonRepository::class)]
class Livraison
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
 
    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dateExpedition = null;
 
    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dateLivraisonPrevue = null;
 
    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dateLivraisonReelle = null;
 
    #[ORM\Column(length: 50)]
    private ?string $statutLivraison = null;
 
    #[ORM\Column(length: 100, nullable: true)]
    private ?string $numeroSuivi = null;
 
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $fraisLivraison = null;
 
    #[ORM\Column(length: 50)]
    private ?string $typeLivraison = null;
 
    #[ORM\OneToOne(inversedBy: 'livraison', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: "commande_id", referencedColumnName: "id", nullable: false)]
    private ?Commande $commande = null;
 
    #[ORM\ManyToOne(targetEntity: SocieteLivraison::class, inversedBy: 'livraisons')]
    #[ORM\JoinColumn(name: "societe_livraison_id", referencedColumnName: "id", nullable: true)]
    private ?SocieteLivraison $societeLivraison = null;
 
    public function __construct()
    {
        $this->statutLivraison = 'en_attente';
        $this->fraisLivraison = '0.00';
    }
 
    public function getId(): ?int { return $this->id; }
 
    public function getDateExpedition(): ?\DateTimeInterface { return $this->dateExpedition; }
    public function setDateExpedition(?\DateTimeInterface $d): static { $this->dateExpedition = $d; return $this; }
 
    public function getDateLivraisonPrevue(): ?\DateTimeInterface { return $this->dateLivraisonPrevue; }
    public function setDateLivraisonPrevue(?\DateTimeInterface $d): static { $this->dateLivraisonPrevue = $d; return $this; }
 
    public function getDateLivraisonReelle(): ?\DateTimeInterface { return $this->dateLivraisonReelle; }
    public function setDateLivraisonReelle(?\DateTimeInterface $d): static { $this->dateLivraisonReelle = $d; return $this; }
 
    public function getStatutLivraison(): ?string { return $this->statutLivraison; }
    public function setStatutLivraison(string $s): static { $this->statutLivraison = $s; return $this; }
 
    public function getNumeroSuivi(): ?string { return $this->numeroSuivi; }
    public function setNumeroSuivi(?string $n): static { $this->numeroSuivi = $n; return $this; }
 
    public function getFraisLivraison(): ?string { return $this->fraisLivraison; }
    public function setFraisLivraison(string $f): static { $this->fraisLivraison = $f; return $this; }
 
    public function getTypeLivraison(): ?string { return $this->typeLivraison; }
    public function setTypeLivraison(string $t): static { $this->typeLivraison = $t; return $this; }
 
    public function getCommande(): ?Commande { return $this->commande; }
    public function setCommande(?Commande $c): static { $this->commande = $c; return $this; }
 
    public function getSocieteLivraison(): ?SocieteLivraison { return $this->societeLivraison; }
    public function setSocieteLivraison(?SocieteLivraison $s): static { $this->societeLivraison = $s; return $this; }
 
    public function mettreAJourStatut(string $statut): bool
    {
        $this->statutLivraison = $statut;
        if ($statut === 'livrée') { $this->dateLivraisonReelle = new \DateTime(); }
        return true;
    }
}
