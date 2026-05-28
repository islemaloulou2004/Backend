<?php

namespace App\Entity;

use App\Repository\CategorieRepository;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use Doctrine\ORM\Mapping as ORM;

use Symfony\Component\HttpFoundation\File\File;

use Symfony\Component\Serializer\Annotation\Groups;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Delete;

use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(
    repositoryClass:
    CategorieRepository::class
)]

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
        'groups' => ['categorie:read']
    ],

    denormalizationContext: [
        'groups' => ['categorie:write']
    ],

    formats: [
        'jsonld',
        'json',
        'multipart'
    ]
)]

class Categorie
{
    // =====================================
    // ID
    // =====================================

    #[ORM\Id]

    #[ORM\GeneratedValue]

    #[ORM\Column]

    #[Groups([
        'categorie:read',
        'produit:read'
    ])]

    private ?int $id = null;

    // =====================================
    // NOM
    // =====================================

    #[ORM\Column(length: 255)]

    #[Groups([
        'categorie:read',
        'categorie:write',
        'produit:read'
    ])]

    private ?string $nom = null;

    // =====================================
    // SLUG
    // =====================================

    #[ORM\Column(
        length: 255,
        nullable: true
    )]

    #[Groups([
        'categorie:read',
        'categorie:write',
        'produit:read'
    ])]

    private ?string $slug = null;

    // =====================================
    // DESCRIPTION
    // =====================================

    #[ORM\Column(
        type: 'text',
        nullable: true
    )]

    #[Groups([
        'categorie:read',
        'categorie:write'
    ])]

    private ?string $description = null;

    // =====================================
    // IMAGE
    // =====================================

    #[ORM\Column(
        length: 255,
        nullable: true
    )]

    #[Groups([
        'categorie:read',
        'categorie:write'
    ])]

    private ?string $image = null;

    // =====================================
    // IMAGE FILE
    // =====================================

    #[Vich\UploadableField(
        mapping: 'category_images',
        fileNameProperty: 'image'
    )]

    private ?File $imageFile = null;

    // =====================================
    // STATUS
    // =====================================

    #[ORM\Column(type: 'boolean')]

    #[Groups([
        'categorie:read',
        'categorie:write'
    ])]

    private ?bool $status = true;

    // =====================================
    // CREATED AT
    // =====================================

    #[ORM\Column(type: 'datetime')]

    #[Groups([
        'categorie:read'
    ])]

    private ?\DateTimeInterface $createdAt = null;

    // =====================================
    // UPDATED AT
    // =====================================

    #[ORM\Column(nullable: true)]

    private ?\DateTimeImmutable $updatedAt = null;

    // =====================================
    // PRODUITS
    // =====================================

    #[ORM\OneToMany(
        mappedBy: 'categorie',
        targetEntity: Produit::class
    )]

    private Collection $produits;

    // =====================================
    // CONSTRUCTOR
    // =====================================

    public function __construct()
    {
        $this->produits =
            new ArrayCollection();

        $this->createdAt =
            new \DateTime();
    }

    // =====================================
    // GET ID
    // =====================================

    public function getId(): ?int
    {
        return $this->id;
    }

    // =====================================
    // NOM
    // =====================================

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(
        string $nom
    ): self
    {
        $this->nom = $nom;

        return $this;
    }

    // =====================================
    // SLUG
    // =====================================

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(
        ?string $slug
    ): self
    {
        $this->slug = $slug;

        return $this;
    }

    // =====================================
    // DESCRIPTION
    // =====================================

    public function getDescription():
    ?string
    {
        return $this->description;
    }

    public function setDescription(
        ?string $description
    ): self
    {
        $this->description =
            $description;

        return $this;
    }

    // =====================================
    // IMAGE
    // =====================================

    public function getImage():
    ?string
    {
        return $this->image;
    }

    public function setImage(
        ?string $image
    ): self
    {
        $this->image =
            $image;

        return $this;
    }

    // =====================================
    // IMAGE FILE
    // =====================================

    public function setImageFile(
        ?File $imageFile = null
    ): void
    {
        $this->imageFile =
            $imageFile;

        if ($imageFile)
        {
            $this->updatedAt =
                new \DateTimeImmutable();
        }
    }

    public function getImageFile():
    ?File
    {
        return $this->imageFile;
    }

    // =====================================
    // STATUS
    // =====================================

    public function getStatus():
    ?bool
    {
        return $this->status;
    }

    public function setStatus(
        bool $status
    ): self
    {
        $this->status =
            $status;

        return $this;
    }

    // =====================================
    // CREATED AT
    // =====================================

    public function getCreatedAt():
    ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(
        \DateTimeInterface $createdAt
    ): self
    {
        $this->createdAt =
            $createdAt;

        return $this;
    }

    // =====================================
    // UPDATED AT
    // =====================================

    public function getUpdatedAt():
    ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(
        ?\DateTimeImmutable $updatedAt
    ): self
    {
        $this->updatedAt =
            $updatedAt;

        return $this;
    }

    // =====================================
    // PRODUITS
    // =====================================

    public function getProduits():
    Collection
    {
        return $this->produits;
    }

    public function addProduit(
        Produit $produit
    ): self
    {
        if (
            !$this->produits
                ->contains($produit)
        )
        {
            $this->produits
                ->add($produit);

            $produit
                ->setCategorie($this);
        }

        return $this;
    }

    public function removeProduit(
        Produit $produit
    ): self
    {
        if (
            $this->produits
                ->removeElement($produit)
        )
        {
            if (
                $produit
                    ->getCategorie()
                === $this
            )
            {
                $produit
                    ->setCategorie(null);
            }
        }

        return $this;
    }
}