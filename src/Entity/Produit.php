<?php

namespace App\Entity;

use App\Repository\ProduitRepository;

use Doctrine\ORM\Mapping as ORM;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Delete;

use Symfony\Component\Serializer\Annotation\Groups;

use Vich\UploaderBundle\Mapping\Annotation as Vich;

use Symfony\Component\HttpFoundation\File\File;

#[ORM\Entity(repositoryClass: ProduitRepository::class)]

#[Vich\Uploadable]

#[ApiResource(

    operations: [

        new Get(),

        new GetCollection(),

        new Post(),

        new Put(),

        new Patch(),

        new Delete()

    ],

    normalizationContext: [
        'groups' => ['produit:read']
    ],

    denormalizationContext: [
        'groups' => ['produit:write']
    ],

    
)]

class Produit
{
    // =====================================
    // ID
    // =====================================

    #[ORM\Id]

    #[ORM\GeneratedValue]

    #[ORM\Column]

    #[Groups(['produit:read'])]

    private ?int $id = null;

    // =====================================
    // NOM
    // =====================================

    #[ORM\Column(length: 255)]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?string $nom = null;

    // =====================================
    // SLUG
    // =====================================

    #[ORM\Column(
        length: 255,
        unique: true
    )]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?string $slug = null;

    // =====================================
    // DESCRIPTION
    // =====================================

    #[ORM\Column(type: 'text')]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?string $description = null;

    // =====================================
    // PRIX
    // =====================================

    #[ORM\Column(type: 'float')]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?float $prix = null;

    // =====================================
    // STOCK
    // =====================================

    #[ORM\Column]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?int $stock = null;

    // =====================================
    // IMAGE URL
    // =====================================

    #[ORM\Column(
        length: 255,
        nullable: true
    )]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?string $imageUrl = null;

    // =====================================
    // IMAGE FILE
    // =====================================

    #[Vich\UploadableField(
        mapping: 'produit_image',
        fileNameProperty: 'imageUrl'
    )]

    private ?File $imageFile = null;

    // =====================================
    // UPDATED AT
    // =====================================

    #[ORM\Column(
        type: 'datetime_immutable',
        nullable: true
    )]

    private ?\DateTimeImmutable $updatedAt = null;

    // =====================================
    // TAUX PROMOTION
    // =====================================

    #[ORM\Column(
        type: 'float',
        nullable: true
    )]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?float $tauxPromotion = null;

    // =====================================
    // TYPE
    // =====================================

    #[ORM\Column(length: 20)]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?string $type = 'solaire';

    // =====================================
    // GENRE
    // =====================================

    #[ORM\Column(length: 20)]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?string $genre = 'mixte';

    // =====================================
    // CATEGORIE
    // =====================================

    #[ORM\ManyToOne(
        targetEntity: Categorie::class,
        inversedBy: 'produits'
    )]

    #[ORM\JoinColumn(
        nullable: true,
        onDelete: 'SET NULL'
    )]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?Categorie $categorie = null;

    // =====================================
    // STATUS
    // =====================================

    #[ORM\Column(type: 'boolean')]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?bool $status = true;

    // =====================================
    // MARQUE
    // =====================================

    #[ORM\Column(
        length: 255,
        nullable: true
    )]

    #[Groups([
        'produit:read',
        'produit:write'
    ])]

    private ?string $marque = null;

    // =====================================
    // REQUIRES PRESCRIPTION
    // =====================================

    #[ORM\Column(type: 'boolean')]

    #[Groups([
        'produit:read',
        'produit:write',
        'categorie:read'
    ])]

    private ?bool $requiresPrescription = false;

    // =====================================
    // GETTERS / SETTERS
    // =====================================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(
        string $nom
    ): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(
        string $slug
    ): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(
        string $description
    ): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(
        float $prix
    ): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(
        int $stock
    ): static
    {
        $this->stock = $stock;

        return $this;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    public function setImageUrl(
        ?string $imageUrl
    ): static
    {
        $this->imageUrl = $imageUrl;

        return $this;
    }

    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function setImageFile(
        ?File $imageFile = null
    ): void
    {
        $this->imageFile = $imageFile;

        if ($imageFile)
        {
            $this->updatedAt =
                new \DateTimeImmutable();
        }
    }

    public function getUpdatedAt():
    ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(
        ?\DateTimeImmutable $updatedAt
    ): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getTauxPromotion():
    ?float
    {
        return $this->tauxPromotion;
    }

    public function setTauxPromotion(
        ?float $tauxPromotion
    ): static
    {
        $this->tauxPromotion =
            $tauxPromotion;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(
        string $type
    ): static
    {
        $this->type = $type;

        return $this;
    }

    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function setGenre(
        string $genre
    ): static
    {
        $this->genre = $genre;

        return $this;
    }

    public function getCategorie():
    ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(
        ?Categorie $categorie
    ): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getStatus(): ?bool
    {
        return $this->status;
    }

    public function setStatus(
        bool $status
    ): static
    {
        $this->status = $status;

        return $this;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(
        ?string $marque
    ): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getRequiresPrescription(): ?bool
    {
        return $this->requiresPrescription;
    }

    public function setRequiresPrescription(
        bool $requiresPrescription
    ): static
    {
        $this->requiresPrescription =
            $requiresPrescription;

        return $this;
    }
}