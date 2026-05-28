<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class RegisterRequest
{
    #[Assert\NotBlank(message: 'Le nom est requis')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le nom doit contenir au moins 2 caractères', maxMessage: 'Le nom ne peut pas dépasser 100 caractères')]
    public ?string $nom = null;

    #[Assert\NotBlank(message: 'Le prénom est requis')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le prénom doit contenir au moins 2 caractères', maxMessage: 'Le prénom ne peut pas dépasser 100 caractères')]
    public ?string $prenom = null;

    #[Assert\NotBlank(message: 'L\'email est requis')]
    #[Assert\Email(message: 'L\'email n\'est pas valide')]
    public ?string $email = null;

    #[Assert\NotBlank(message: 'Le numéro de téléphone est requis')]
    #[Assert\Regex(pattern: '/^[0-9]{8,15}$/', message: 'Le numéro de téléphone n\'est pas valide')]
    public ?string $telephone = null;

    #[Assert\NotBlank(message: 'L\'indicatif pays est requis')]
    public ?string $countryCode = null;

    #[Assert\NotBlank(message: 'Le mot de passe est requis')]
    #[Assert\Length(min: 8, minMessage: 'Le mot de passe doit contenir au moins 8 caractères')]
    public ?string $password = null;

    #[Assert\NotBlank(message: 'La confirmation du mot de passe est requise')]
    public ?string $confirmPassword = null;

    #[Assert\IsTrue(message: 'Vous devez accepter les termes et conditions')]
    public ?bool $termsAccepted = null;
}