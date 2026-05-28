<?php

namespace App\Entity;

use App\Entity\Utilisateur;
use App\Entity\LigneCommande;
use App\Entity\Livraison;
use App\Repository\CommandeRepository;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use Doctrine\ORM\Mapping as ORM;

use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(
    repositoryClass: CommandeRepository::class
)]

class Commande
{
    // =========================
    // ID
    // =========================

    #[ORM\Id]

    #[ORM\GeneratedValue]

    #[ORM\Column]

    #[Groups(['commande:read'])]
    private ?int $id = null;

    // =========================
    // CLIENT
    // =========================

    #[ORM\ManyToOne(
        targetEntity: Utilisateur::class,
        inversedBy: 'commandes'
    )]

    #[ORM\JoinColumn(
        nullable: false,
        onDelete: 'CASCADE'
    )]

    #[Groups(['commande:read', 'commande:write'])]
    private ?Utilisateur $client = null;

    // =========================
    // LIGNES COMMANDE
    // =========================

    #[ORM\OneToMany(
        mappedBy: 'commande',
        targetEntity: LigneCommande::class,
        cascade: ['persist', 'remove'],
        orphanRemoval: true
    )]

    #[Groups(['commande:read', 'commande:write'])]
    private Collection $ligneCommandes;

    // =========================
    // LIVRAISON
    // =========================

    #[ORM\OneToOne(
        mappedBy: 'commande',
        targetEntity: Livraison::class,
        cascade: ['persist', 'remove']
    )]

    #[Groups(['commande:read', 'commande:write'])]
    private ?Livraison $livraison = null;

    // =========================
    // DATE COMMANDE
    // =========================

    #[ORM\Column(type: 'datetime')]

    #[Groups(['commande:read'])]
    private ?\DateTimeInterface $dateCommande = null;

    // =========================
    // STATUT
    // =========================

    #[ORM\Column(length: 100)]

    #[Groups(['commande:read', 'commande:write'])]
    private ?string $statutCommande =
        'En panier';

    // =========================
    // TOTAL
    // =========================

    #[ORM\Column(
        type: 'decimal',
        precision: 10,
        scale: 2
    )]

    #[Groups(['commande:read', 'commande:write'])]
    private ?string $montantTotal =
        '0.00';

    // =========================
    // REFERENCE
    // =========================

    #[ORM\Column(
        length: 100,
        unique: true
    )]

    #[Groups(['commande:read'])]
    private ?string $reference = null;

    // =========================
    // NOTE
    // =========================

    #[ORM\Column(
        type: 'text',
        nullable: true
    )]

    #[Groups(['commande:read', 'commande:write'])]
    private ?string $note = null;

    // =========================
    // CONSTRUCTEUR
    // =========================

    public function __construct()
    {
        $this->ligneCommandes =
            new ArrayCollection();

        $this->dateCommande =
            new \DateTime();

        $this->reference =
            'CMD-' . time() . '-' . rand(1000, 9999);

        $this->montantTotal =
            '0.00';
    }

    // =========================
    // GET ID
    // =========================

    public function getId(): ?int
    {
        return $this->id;
    }

    // =========================
    // CLIENT
    // =========================

    public function getClient(): ?Utilisateur
    {
        return $this->client;
    }

    public function setClient(
        ?Utilisateur $client
    ): static {

        $this->client = $client;

        return $this;
    }

    // =========================
    // LIGNES COMMANDE
    // =========================

    public function getLigneCommandes(): Collection
    {
        return $this->ligneCommandes;
    }

    public function addLigneCommande(
        LigneCommande $ligneCommande
    ): static {

        if (
            !$this->ligneCommandes
                ->contains($ligneCommande)
        ) {

            $this->ligneCommandes
                ->add($ligneCommande);

            $ligneCommande
                ->setCommande($this);
        }

        return $this;
    }

    public function removeLigneCommande(
        LigneCommande $ligneCommande
    ): static {

        if (
            $this->ligneCommandes
                ->removeElement($ligneCommande)
        ) {

            if (
                $ligneCommande
                    ->getCommande() === $this
            ) {

                $ligneCommande
                    ->setCommande(null);
            }
        }

        return $this;
    }

    // =========================
    // LIVRAISON
    // =========================

    public function getLivraison(): ?Livraison
    {
        return $this->livraison;
    }

    public function setLivraison(
        ?Livraison $livraison
    ): static {

        $this->livraison = $livraison;

        return $this;
    }

    // =========================
    // DATE COMMANDE
    // =========================

    public function getDateCommande(): ?\DateTimeInterface
    {
        return $this->dateCommande;
    }

    public function setDateCommande(
        \DateTimeInterface $dateCommande
    ): static {

        $this->dateCommande =
            $dateCommande;

        return $this;
    }

    // =========================
    // STATUT
    // =========================

    public function getStatutCommande(): ?string
    {
        return $this->statutCommande;
    }

    public function setStatutCommande(
        string $statutCommande
    ): static {

        $this->statutCommande =
            $statutCommande;

        return $this;
    }

    // =========================
    // TOTAL
    // =========================

    public function getMontantTotal(): ?string
    {
        return $this->montantTotal;
    }

    public function setMontantTotal(
        string $montantTotal
    ): static {

        $this->montantTotal =
            $montantTotal;

        return $this;
    }

    // =========================
    // REFERENCE
    // =========================

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(
        string $reference
    ): static {

        $this->reference =
            $reference;

        return $this;
    }

    // =========================
    // NOTE
    // =========================

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(
        ?string $note
    ): static {

        $this->note = $note;

        return $this;
    }

    // =========================
    // CALCUL TOTAL
    // =========================

    public function calculerTotal(): string
    {
        $total = 0;

        foreach (
            $this->ligneCommandes
            as $ligneCommande
        ) {

            if (
                $ligneCommande->getProduit()
            ) {

                $total +=
                    $ligneCommande
                        ->getQuantite()
                    *
                    $ligneCommande
                        ->getProduit()
                        ->getPrix();
            }
        }

        $this->montantTotal =
            (string) $total;

        return $this->montantTotal;
    }

    // =========================
    // VIDER COMMANDE
    // =========================

    public function viderCommande(): void
    {
        foreach (
            $this->ligneCommandes
            as $ligneCommande
        ) {

            $ligneCommande
                ->setCommande(null);
        }

        $this->ligneCommandes
            ->clear();

        $this->montantTotal =
            '0.00';
    }
}