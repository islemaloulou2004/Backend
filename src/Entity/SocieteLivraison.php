<?php
 
namespace App\Entity;
 
use App\Repository\SocieteLivraisonRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
 
#[ORM\Entity(repositoryClass: SocieteLivraisonRepository::class)]
class SocieteLivraison
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
 
    #[ORM\Column(length: 255)]
    private ?string $nomSociete = null;
 
    #[ORM\Column(length: 20)]
    private ?string $telephone = null;
 
    #[ORM\Column(length: 255)]
    private ?string $siege = null;
 
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;
 
    #[ORM\OneToMany(mappedBy: 'societeLivraison', targetEntity: Livraison::class)]
    private Collection $livraisons;
 
    public function __construct()
    {
        $this->livraisons = new ArrayCollection();
    }
 
    public function getId(): ?int { return $this->id; }
 
    public function getNomSociete(): ?string { return $this->nomSociete; }
    public function setNomSociete(string $n): static { $this->nomSociete = $n; return $this; }
 
    public function getTelephone(): ?string { return $this->telephone; }
    public function setTelephone(string $t): static { $this->telephone = $t; return $this; }
 
    public function getSiege(): ?string { return $this->siege; }
    public function setSiege(string $s): static { $this->siege = $s; return $this; }
 
    public function getAdresse(): ?string { return $this->adresse; }
    public function setAdresse(?string $a): static { $this->adresse = $a; return $this; }
 
    public function getLivraisons(): Collection { return $this->livraisons; }
 
    public function addLivraison(Livraison $livraison): static
    {
        if (!$this->livraisons->contains($livraison)) {
            $this->livraisons->add($livraison);
            $livraison->setSocieteLivraison($this);
        }
        return $this;
    }
 
    public function removeLivraison(Livraison $livraison): static
    {
        if ($this->livraisons->removeElement($livraison)) {
            if ($livraison->getSocieteLivraison() === $this) {
                $livraison->setSocieteLivraison(null);
            }
        }
        return $this;
    }
}
 
