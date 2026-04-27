<?php

namespace App\DTO;

class ProduitRequest
{
    public ?string $nom = null;
    public ?string $description = null;
    public ?float $prix = null;
    public ?int $stock = null;
    public ?string $typeProduit = null;
    public ?string $imageUrl = null;
    public ?float $tauxPromotion = null;
    public ?int $categorie = null;
}