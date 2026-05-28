<?php

namespace App\Entity;

use App\Entity\Commande;
use App\Repository\UtilisateurRepository;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]

#[ORM\Table(name: 'utilisateur')]

#[ORM\InheritanceType('SINGLE_TABLE')]

#[ORM\DiscriminatorColumn(
    name: 'type',
    type: 'string'
)]

#[ORM\DiscriminatorMap([
    'admin' => Administrateur::class,
    'client' => Client::class
])]

#[UniqueEntity(
    fields: ['email'],
    message: 'Email déjà utilisé'
)]

#[UniqueEntity(
    fields: ['telephone'],
    message: 'Numéro de téléphone déjà utilisé'
)]

abstract class Utilisateur
implements
    UserInterface,
    PasswordAuthenticatedUserInterface
{
    #[ORM\Id]

    #[ORM\GeneratedValue]

    #[ORM\Column]

    private ?int $id = null;

    #[ORM\Column(
        length: 180,
        unique: true
    )]

    #[Assert\NotBlank]

    #[Assert\Email]

    private ?string $email = null;

    #[ORM\Column]

    #[Assert\NotBlank]

    #[Assert\Length(min: 8)]

    private ?string $password = null;

    #[ORM\Column(length: 100)]

    #[Assert\NotBlank]

    private ?string $nom = null;

    #[ORM\Column(length: 100)]

    #[Assert\NotBlank]

    private ?string $prenom = null;

    #[ORM\Column(
        length: 20,
        unique: true,
        nullable: true
    )]

    private ?string $telephone = null;

    #[ORM\Column(
        length: 100,
        nullable: true
    )]

    private ?string $ville = null;

    #[ORM\Column(
        length: 255,
        nullable: true
    )]

    private ?string $adresse = null;

    #[ORM\Column(
        length: 20,
        nullable: true
    )]

    private ?string $codePostal = null;

    #[ORM\Column(
        length: 100,
        nullable: true
    )]

    private ?string $pays = null;

    #[ORM\Column(
        type: Types::DATE_MUTABLE,
        nullable: true
    )]

    private ?\DateTimeInterface $dateNaissance = null;

    #[ORM\Column(type: Types::JSON)]

    private array $roles = [];

    #[ORM\Column]

    private bool $isActive = true;

    #[ORM\Column(
        type: Types::DATETIME_MUTABLE
    )]

    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(
        type: Types::DATETIME_MUTABLE,
        nullable: true
    )]

    private ?\DateTimeInterface $updatedAt = null;

    // =========================
    // COMMANDES
    // =========================

    #[ORM\OneToMany(
        mappedBy: 'client',
        targetEntity: Commande::class
    )]

    private Collection $commandes;

    // =========================
    // CONSTRUCTEUR
    // =========================

    public function __construct()
    {
        $this->commandes =
            new ArrayCollection();

        $this->createdAt =
            new \DateTime();
    }

    // =========================
    // GETTERS & SETTERS
    // =========================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(
        string $email
    ): static {

        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(
        string $password
    ): static {

        $this->password = $password;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(
        string $nom
    ): static {

        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(
        string $prenom
    ): static {

        $this->prenom = $prenom;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(
        ?string $telephone
    ): static {

        $this->telephone = $telephone;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(
        ?string $ville
    ): static {

        $this->ville = $ville;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(
        ?string $adresse
    ): static {

        $this->adresse = $adresse;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(
        ?string $codePostal
    ): static {

        $this->codePostal = $codePostal;

        return $this;
    }

    public function getPays(): ?string
    {
        return $this->pays;
    }

    public function setPays(
        ?string $pays
    ): static {

        $this->pays = $pays;

        return $this;
    }

    public function getDateNaissance(): ?\DateTimeImmutable
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(
        ?\DateTimeImmutable $dateNaissance
    ): static {

        $this->dateNaissance =
            $dateNaissance;

        return $this;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;

        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(
        array $roles
    ): static {

        $this->roles = $roles;

        return $this;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(
        bool $isActive
    ): static {

        $this->isActive = $isActive;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(
        ?\DateTimeInterface $createdAt
    ): static {

        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(
        ?\DateTimeInterface $updatedAt
    ): static {

        $this->updatedAt = $updatedAt;

        return $this;
    }

    // =========================
    // COMMANDES
    // =========================

    public function getCommandes(): Collection
    {
        return $this->commandes;
    }

    public function addCommande(
        Commande $commande
    ): static {

        if (
            !$this->commandes->contains($commande)
        ) {

            $this->commandes[] =
                $commande;

            $commande->setClient($this);
        }

        return $this;
    }

    public function removeCommande(
        Commande $commande
    ): static {

        if (
            $this->commandes->removeElement($commande)
        ) {

            if (
                $commande->getClient() === $this
            ) {

                $commande->setClient(null);
            }
        }

        return $this;
    }

    // =========================
    // SECURITY
    // =========================

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function eraseCredentials(): void
    {
    }
}