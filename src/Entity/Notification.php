<?php

namespace App\Entity;

use App\Repository\NotificationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotificationRepository::class)]
class Notification
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $idNotification = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateEnvoi = null;

    #[ORM\Column(length: 255)]
    private ?string $message = null;

    // ✅ nom clair et cohérent
    #[ORM\Column(length: 50)]
    private ?string $typeNotification = null;

    // ✅ statut de lecture
    #[ORM\Column(length: 20, nullable: true)]
    private ?string $statutLecture = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'notifications')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    public function __construct()
    {
        $this->dateEnvoi = new \DateTime();
        $this->statutLecture = 'non_lu';
    }

    public function getIdNotification(): ?int
    {
        return $this->idNotification;
    }

    public function getDateEnvoi(): ?\DateTimeInterface
    {
        return $this->dateEnvoi;
    }

    public function setDateEnvoi(\DateTimeInterface $dateEnvoi): static
    {
        $this->dateEnvoi = $dateEnvoi;
        return $this;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;
        return $this;
    }

    // ✅ IMPORTANT : nom correct
    public function getTypeNotification(): ?string
    {
        return $this->typeNotification;
    }

    public function setTypeNotification(string $typeNotification): static
    {
        $this->typeNotification = $typeNotification;
        return $this;
    }

    // ✅ IMPORTANT : nom correct
    public function getStatutLecture(): ?string
    {
        return $this->statutLecture;
    }

    public function setStatutLecture(?string $statutLecture): static
    {
        $this->statutLecture = $statutLecture;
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

    // 🔥 Méthodes métier utiles
    public function marquerCommeLue(): void
    {
        $this->statutLecture = 'lu';
    }

    public function marquerCommeNonLue(): void
    {
        $this->statutLecture = 'non_lu';
    }

    public function estLue(): bool
    {
        return $this->statutLecture === 'lu';
    }
}