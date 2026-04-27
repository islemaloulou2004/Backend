<?php

namespace App\Entity;

use App\Repository\PrescriptionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrescriptionRepository::class)]
class Prescription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $IdPrescription = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateUpload = null;

    #[ORM\Column(length: 255)]
    private ?string $fichier = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $sphereOD = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $cylindreOD = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $axeOD = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $additionOD = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $sphereOG = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $cylindreOG = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $axeOG = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $additionOG = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $ecartPupillaire = null;

    #[ORM\Column(length: 50)]
    private ?string $statutValidation = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $commentaire = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'prescriptions')]
    #[ORM\JoinColumn(name: "client_id", referencedColumnName: "id")]
    private ?Client $client = null;

    public function __construct()
    {
        $this->dateUpload = new \DateTime();
        $this->statutValidation = 'en_attente';
    }

    public function getIdPrescription(): ?int
    {
        return $this->IdPrescription;
    }

    public function getDateUpload(): ?\DateTimeInterface
    {
        return $this->dateUpload;
    }

    public function setDateUpload(\DateTimeInterface $dateUpload): static
    {
        $this->dateUpload = $dateUpload;
        return $this;
    }

    public function getFichier(): ?string
    {
        return $this->fichier;
    }

    public function setFichier(string $fichier): static
    {
        $this->fichier = $fichier;
        return $this;
    }

    public function getSphereOD(): ?string
    {
        return $this->sphereOD;
    }

    public function setSphereOD(?string $sphereOD): static
    {
        $this->sphereOD = $sphereOD;
        return $this;
    }

    public function getCylindreOD(): ?string
    {
        return $this->cylindreOD;
    }

    public function setCylindreOD(?string $cylindreOD): static
    {
        $this->cylindreOD = $cylindreOD;
        return $this;
    }

    public function getAxeOD(): ?string
    {
        return $this->axeOD;
    }

    public function setAxeOD(?string $axeOD): static
    {
        $this->axeOD = $axeOD;
        return $this;
    }

    public function getAdditionOD(): ?string
    {
        return $this->additionOD;
    }

    public function setAdditionOD(?string $additionOD): static
    {
        $this->additionOD = $additionOD;
        return $this;
    }

    public function getSphereOG(): ?string
    {
        return $this->sphereOG;
    }

    public function setSphereOG(?string $sphereOG): static
    {
        $this->sphereOG = $sphereOG;
        return $this;
    }

    public function getCylindreOG(): ?string
    {
        return $this->cylindreOG;
    }

    public function setCylindreOG(?string $cylindreOG): static
    {
        $this->cylindreOG = $cylindreOG;
        return $this;
    }

    public function getAxeOG(): ?string
    {
        return $this->axeOG;
    }

    public function setAxeOG(?string $axeOG): static
    {
        $this->axeOG = $axeOG;
        return $this;
    }

    public function getAdditionOG(): ?string
    {
        return $this->additionOG;
    }

    public function setAdditionOG(?string $additionOG): static
    {
        $this->additionOG = $additionOG;
        return $this;
    }

    public function getEcartPupillaire(): ?string
    {
        return $this->ecartPupillaire;
    }

    public function setEcartPupillaire(?string $ecartPupillaire): static
    {
        $this->ecartPupillaire = $ecartPupillaire;
        return $this;
    }

    public function getStatutValidation(): ?string
    {
        return $this->statutValidation;
    }

    public function setStatutValidation(string $statutValidation): static
    {
        $this->statutValidation = $statutValidation;
        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = $commentaire;
        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;
        return $this;
    }

    public function valider(): bool
    {
        $this->statutValidation = 'validée';
        return true;
    }

    public function rejeter(string $motif): bool
    {
        $this->statutValidation = 'rejetée';
        $this->commentaire = $motif;
        return true;
    }

    public function estValidee(): bool
    {
        return $this->statutValidation === 'validée';
    }

    public function estEnAttente(): bool
    {
        return $this->statutValidation === 'en_attente';
    }

    public function estRejetee(): bool
    {
        return $this->statutValidation === 'rejetée';
    }
}
