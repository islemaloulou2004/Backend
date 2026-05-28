<?php

namespace App\Entity;

use App\Entity\Client;
use App\Entity\Commande;
use App\Repository\PrescriptionRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PrescriptionRepository::class)]

class Prescription
{
    // =====================================================
    // ID
    // =====================================================

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]

    private ?int $IdPrescription = null;

    // =====================================================
    // DATE UPLOAD
    // =====================================================

    #[ORM\Column(type: 'datetime')]

    private ?\DateTimeInterface $dateUpload = null;

    // =====================================================
    // FICHIER
    // =====================================================

    #[ORM\Column(length: 255)]

    private ?string $fichier = null;

    // =====================================================
    // OEIL DROIT
    // =====================================================

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $sphereOD = null;

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $cylindreOD = null;

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $axeOD = null;

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $additionOD = null;

    // =====================================================
    // OEIL GAUCHE
    // =====================================================

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $sphereOG = null;

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $cylindreOG = null;

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $axeOG = null;

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $additionOG = null;

    // =====================================================
    // ECART PUPILLAIRE
    // =====================================================

    #[ORM\Column(length: 10, nullable: true)]

    private ?string $ecartPupillaire = null;

    // =====================================================
    // STATUT VALIDATION
    // =====================================================

    #[ORM\Column(length: 50)]

    private ?string $statutValidation = null;

    // =====================================================
    // COMMENTAIRE
    // =====================================================

    #[ORM\Column(type: 'text', nullable: true)]

    private ?string $commentaire = null;

    // =====================================================
    // COMMANDE
    // =====================================================

    #[ORM\ManyToOne(
        targetEntity: Commande::class
    )]

    #[ORM\JoinColumn(
        nullable: true,
        onDelete: "SET NULL"
    )]

    private ?Commande $commande = null;

    // =====================================================
    // CLIENT
    // =====================================================

    #[ORM\ManyToOne(
        targetEntity: Client::class
    )]

    #[ORM\JoinColumn(
        name: "client_id",
        referencedColumnName: "id",
        nullable: true,
        onDelete: "SET NULL"
    )]

    private ?Client $client = null;

    // =====================================================
    // CONSTRUCTEUR
    // =====================================================

    public function __construct()
    {
        $this->dateUpload = new \DateTime();

        $this->statutValidation =
            'EN_ATTENTE';
    }

    // =====================================================
    // GET ID
    // =====================================================

    public function getIdPrescription(): ?int
    {
        return $this->IdPrescription;
    }

    // =====================================================
    // DATE UPLOAD
    // =====================================================

    public function getDateUpload():
        ?\DateTimeInterface
    {
        return $this->dateUpload;
    }

    public function setDateUpload(
        \DateTimeInterface $dateUpload
    ): static {

        $this->dateUpload = $dateUpload;

        return $this;
    }

    // =====================================================
    // FICHIER
    // =====================================================

    public function getFichier(): ?string
    {
        return $this->fichier;
    }

    public function setFichier(
        string $fichier
    ): static {

        $this->fichier = $fichier;

        return $this;
    }

    // =====================================================
    // SPHERE OD
    // =====================================================

    public function getSphereOD(): ?string
    {
        return $this->sphereOD;
    }

    public function setSphereOD(
        ?string $sphereOD
    ): static {

        $this->sphereOD = $sphereOD;

        return $this;
    }

    // =====================================================
    // CYLINDRE OD
    // =====================================================

    public function getCylindreOD(): ?string
    {
        return $this->cylindreOD;
    }

    public function setCylindreOD(
        ?string $cylindreOD
    ): static {

        $this->cylindreOD = $cylindreOD;

        return $this;
    }

    // =====================================================
    // AXE OD
    // =====================================================

    public function getAxeOD(): ?string
    {
        return $this->axeOD;
    }

    public function setAxeOD(
        ?string $axeOD
    ): static {

        $this->axeOD = $axeOD;

        return $this;
    }

    // =====================================================
    // ADDITION OD
    // =====================================================

    public function getAdditionOD(): ?string
    {
        return $this->additionOD;
    }

    public function setAdditionOD(
        ?string $additionOD
    ): static {

        $this->additionOD = $additionOD;

        return $this;
    }

    // =====================================================
    // SPHERE OG
    // =====================================================

    public function getSphereOG(): ?string
    {
        return $this->sphereOG;
    }

    public function setSphereOG(
        ?string $sphereOG
    ): static {

        $this->sphereOG = $sphereOG;

        return $this;
    }

    // =====================================================
    // CYLINDRE OG
    // =====================================================

    public function getCylindreOG(): ?string
    {
        return $this->cylindreOG;
    }

    public function setCylindreOG(
        ?string $cylindreOG
    ): static {

        $this->cylindreOG = $cylindreOG;

        return $this;
    }

    // =====================================================
    // AXE OG
    // =====================================================

    public function getAxeOG(): ?string
    {
        return $this->axeOG;
    }

    public function setAxeOG(
        ?string $axeOG
    ): static {

        $this->axeOG = $axeOG;

        return $this;
    }

    // =====================================================
    // ADDITION OG
    // =====================================================

    public function getAdditionOG(): ?string
    {
        return $this->additionOG;
    }

    public function setAdditionOG(
        ?string $additionOG
    ): static {

        $this->additionOG = $additionOG;

        return $this;
    }

    // =====================================================
    // ECART PUPILLAIRE
    // =====================================================

    public function getEcartPupillaire(): ?string
    {
        return $this->ecartPupillaire;
    }

    public function setEcartPupillaire(
        ?string $ecartPupillaire
    ): static {

        $this->ecartPupillaire =
            $ecartPupillaire;

        return $this;
    }

    // =====================================================
    // STATUT VALIDATION
    // =====================================================

    public function getStatutValidation(): ?string
    {
        return $this->statutValidation;
    }

    public function setStatutValidation(
        string $statutValidation
    ): static {

        $this->statutValidation =
            $statutValidation;

        return $this;
    }

    // =====================================================
    // COMMENTAIRE
    // =====================================================

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(
        ?string $commentaire
    ): static {

        $this->commentaire =
            $commentaire;

        return $this;
    }

    // =====================================================
    // COMMANDE
    // =====================================================

    public function getCommande(): ?Commande
    {
        return $this->commande;
    }

    public function setCommande(
        ?Commande $commande
    ): static {

        $this->commande = $commande;

        return $this;
    }

    // =====================================================
    // CLIENT
    // =====================================================

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(
        ?Client $client
    ): static {

        $this->client = $client;

        return $this;
    }

    // =====================================================
    // VALIDER
    // =====================================================

    public function valider(): bool
    {
        $this->statutValidation =
            'VALIDEE';

        return true;
    }

    // =====================================================
    // REJETER
    // =====================================================

    public function rejeter(
        string $motif
    ): bool {

        $this->statutValidation =
            'REFUSEE';

        $this->commentaire =
            $motif;

        return true;
    }

    // =====================================================
    // EST VALIDEE
    // =====================================================

    public function estValidee(): bool
    {
        return $this->statutValidation
            === 'VALIDEE';
    }

    // =====================================================
    // EST EN ATTENTE
    // =====================================================

    public function estEnAttente(): bool
    {
        return $this->statutValidation
            === 'EN_ATTENTE';
    }

    // =====================================================
    // EST REJETEE
    // =====================================================

    public function estRejetee(): bool
    {
        return $this->statutValidation
            === 'REFUSEE';
    }
}