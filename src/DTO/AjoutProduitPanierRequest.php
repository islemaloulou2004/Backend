<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class AjoutProduitPanierRequest
{
    #[Assert\NotNull]
    public ?int $panierId = null;

    #[Assert\NotNull]
    public ?int $produitId = null;

    #[Assert\Positive]
    public ?int $quantite = 1;
}