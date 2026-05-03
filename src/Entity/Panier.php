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

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $total = '0.00';

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\OneToMany(
        mappedBy: 'panier',
        targetEntity: LignePanier::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true // 🔥 important
    )]
    private Collection $lignePaniers;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateCreation = null;

    public function __construct()
    {
        $this->lignePaniers = new ArrayCollection();
        $this->dateCreation = new \DateTime();
    }

    // ========================
    // GETTERS / SETTERS
    // ========================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTotal(): ?string
    {
        return $this->total;
    }

    public function setTotal(string $total): static
    {
        $this->total = $total;
        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(Client $client): static
    {
        $this->client = $client;
        return $this;
    }

    public function getLignePaniers(): Collection
    {
        return $this->lignePaniers;
    }

    public function addLignePanier(LignePanier $ligne): static
    {
        if (!$this->lignePaniers->contains($ligne)) {
            $this->lignePaniers->add($ligne);
            $ligne->setPanier($this);
        }

        return $this;
    }

    public function removeLignePanier(LignePanier $ligne): static
    {
        if ($this->lignePaniers->removeElement($ligne)) {
            if ($ligne->getPanier() === $this) {
                $ligne->setPanier(null);
            }
        }

        return $this;
    }

    // ========================
    // LOGIQUE METIER
    // ========================

    public function calculerTotal(): string
    {
        $total = 0;

        foreach ($this->lignePaniers as $ligne) {
            $total += $ligne->getQuantite() * $ligne->getProduit()->getPrix();
        }

        $this->total = (string)$total;

        return $this->total;
    }

    // 🔥 IMPORTANT (CORRECTION ERREUR 500)
    public function viderPanier(): void
    {
        foreach ($this->lignePaniers as $ligne) {
            $ligne->setPanier(null); // casser relation
        }

        $this->lignePaniers->clear();
        $this->total = '0.00';
    }
}