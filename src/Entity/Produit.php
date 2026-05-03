<?php

namespace App\Entity;

use App\Repository\ProduitRepository;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: ProduitRepository::class)]
#[ApiResource(
    normalizationContext: ['groups' => ['produit:read']],
    denormalizationContext: ['groups' => ['produit:write']]
)]
class Produit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['produit:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['produit:read', 'produit:write'])]
    private ?string $nom = null;

    #[ORM\Column(type: 'text')]
    #[Groups(['produit:read', 'produit:write'])]
    private ?string $description = null;

    #[ORM\Column(type: 'float')]
    #[Groups(['produit:read', 'produit:write'])]
    private ?float $prix = null;

    #[ORM\Column]
    #[Groups(['produit:read', 'produit:write'])]
    private ?int $stock = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['produit:read', 'produit:write'])]
    private ?string $imageUrl = null;

    #[ORM\Column(type: 'float', nullable: true)]
    #[Groups(['produit:read', 'produit:write'])]
    private ?float $tauxPromotion = null;

    // ✅ TYPE (solaire / optique)
    #[ORM\Column(length: 20, options: ['default' => 'solaire'])]
    #[Groups(['produit:read', 'produit:write'])]
    private ?string $type = 'solaire';

    // ✅ GENRE (homme / femme / mixte)
    #[ORM\Column(length: 20, options: ['default' => 'mixte'])]
    #[Groups(['produit:read', 'produit:write'])]
    private ?string $genre = 'mixte';

    #[ORM\ManyToOne(targetEntity: Categorie::class, inversedBy: 'produits')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['produit:read', 'produit:write'])]
    private ?Categorie $categorie = null;

    // ✅ STATUS
    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    #[Groups(['produit:read', 'produit:write'])]
    private ?bool $status = true;

    // ✅ MARQUE
    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['produit:read', 'produit:write'])]
    private ?string $marque = null;

    // =========================
    // GETTERS / SETTERS
    // =========================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): static
    {
        $this->prix = $prix;
        return $this;
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(int $stock): static
    {
        $this->stock = $stock;
        return $this;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    public function setImageUrl(?string $imageUrl): static
    {
        $this->imageUrl = $imageUrl;
        return $this;
    }

    public function getTauxPromotion(): ?float
    {
        return $this->tauxPromotion;
    }

    public function setTauxPromotion(?float $tauxPromotion): static
    {
        $this->tauxPromotion = $tauxPromotion;
        return $this;
    }

    // ✅ TYPE
    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    // ✅ GENRE
    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function setGenre(string $genre): static
    {
        $this->genre = $genre;
        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;
        return $this;
    }

    // ✅ STATUS (corrigé)
    public function getStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(bool $status): static
    {
        $this->status = $status;
        return $this;
    }

    // ✅ MARQUE
    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(?string $marque): static
    {
        $this->marque = $marque;
        return $this;
    }
}