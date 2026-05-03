<?php

namespace App\DTO;

class ProduitRequest
{
    public ?string $nom = null;
    public ?string $description = null;
    public ?float $prix = null;
    public ?int $stock = null;

    // ✅ NOUVEAU
    public ?string $type = null;      // solaire / optique
    public ?string $genre = null;     // homme / femme / mixte

    public ?string $marque = null;

    public ?string $imageUrl = null;
    public ?float $tauxPromotion = null;

    public ?bool $status = null;

    // ✅ IMPORTANT (corrigé)
    public ?int $categorieId = null;
}