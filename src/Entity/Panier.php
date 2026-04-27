<?php
 
namespace App\Entity;
 
use App\Repository\PanierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
 
#[ORM\Entity(repositoryClass: PanierRepository::class)]
class Panier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
 
    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateCreation = null;
 
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $total = '0.00';
 
    #[ORM\OneToOne(inversedBy: 'panier', cascade: ['persist', 'remove'])]
    #[ORM\JoinColumn(name: "client_id", referencedColumnName: "id", nullable: false)]
    private ?Client $client = null;
 
    #[ORM\OneToMany(mappedBy: 'panier', targetEntity: LigneCommande::class)]
    private Collection $lignesCommande;
 
    public function __construct()
    {
        $this->lignesCommande = new ArrayCollection();
        $this->dateCreation = new \DateTime();
    }
 
    public function getId(): ?int { return $this->id; }
 
    public function getDateCreation(): ?\DateTimeInterface { return $this->dateCreation; }
    public function setDateCreation(\DateTimeInterface $d): static { $this->dateCreation = $d; return $this; }
 
    public function getTotal(): ?string { return $this->total; }
    public function setTotal(string $t): static { $this->total = $t; return $this; }
 
    public function getClient(): ?Client { return $this->client; }
    public function setClient(Client $c): static { $this->client = $c; return $this; }
 
    public function getLignesCommande(): Collection { return $this->lignesCommande; }
 
    public function addLigneCommande(LigneCommande $ligne): static
    {
        if (!$this->lignesCommande->contains($ligne)) {
            $this->lignesCommande->add($ligne);
            $ligne->setPanier($this);
        }
        return $this;
    }
 
    public function removeLigneCommande(LigneCommande $ligne): static
    {
        if ($this->lignesCommande->removeElement($ligne)) {
            if ($ligne->getPanier() === $this) {
                $ligne->setPanier(null);
            }
        }
        return $this;
    }
 
    public function viderPanier(): bool { $this->lignesCommande->clear(); $this->total = '0.00'; return true; }
 
    public function calculerTotal(): string
    {
        $total = 0;
        foreach ($this->lignesCommande as $ligne) {
            $total += (float) $ligne->calculerSousTotal();
        }
        $this->total = (string) $total;
        return $this->total;
    }
}