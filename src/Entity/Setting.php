<?php

namespace App\Entity;

use App\Repository\SettingRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SettingRepository::class)]
class Setting
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $siteTitle = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $siteUrl = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $defaultTimezone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lightLogo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $darkLogo = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $favicon = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mailHost = null;

    #[ORM\Column(nullable: true)]
    private ?int $mailPort = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mailUsername = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mailPassword = null;

    // =========================
    // GETTERS / SETTERS
    // =========================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSiteTitle(): ?string
    {
        return $this->siteTitle;
    }

    public function setSiteTitle(?string $siteTitle): static
    {
        $this->siteTitle = $siteTitle;

        return $this;
    }

    public function getSiteUrl(): ?string
    {
        return $this->siteUrl;
    }

    public function setSiteUrl(?string $siteUrl): static
    {
        $this->siteUrl = $siteUrl;

        return $this;
    }

    public function getDefaultTimezone(): ?string
    {
        return $this->defaultTimezone;
    }

    public function setDefaultTimezone(?string $defaultTimezone): static
    {
        $this->defaultTimezone = $defaultTimezone;

        return $this;
    }

    public function getLightLogo(): ?string
    {
        return $this->lightLogo;
    }

    public function setLightLogo(?string $lightLogo): static
    {
        $this->lightLogo = $lightLogo;

        return $this;
    }

    public function getDarkLogo(): ?string
    {
        return $this->darkLogo;
    }

    public function setDarkLogo(?string $darkLogo): static
    {
        $this->darkLogo = $darkLogo;

        return $this;
    }

    public function getFavicon(): ?string
    {
        return $this->favicon;
    }

    public function setFavicon(?string $favicon): static
    {
        $this->favicon = $favicon;

        return $this;
    }

    public function getMailHost(): ?string
    {
        return $this->mailHost;
    }

    public function setMailHost(?string $mailHost): static
    {
        $this->mailHost = $mailHost;

        return $this;
    }

    public function getMailPort(): ?int
    {
        return $this->mailPort;
    }

    public function setMailPort(?int $mailPort): static
    {
        $this->mailPort = $mailPort;

        return $this;
    }

    public function getMailUsername(): ?string
    {
        return $this->mailUsername;
    }

    public function setMailUsername(?string $mailUsername): static
    {
        $this->mailUsername = $mailUsername;

        return $this;
    }

    public function getMailPassword(): ?string
    {
        return $this->mailPassword;
    }

    public function setMailPassword(?string $mailPassword): static
    {
        $this->mailPassword = $mailPassword;

        return $this;
    }
}