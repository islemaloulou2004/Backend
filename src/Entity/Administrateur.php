<?php

namespace App\Entity;

use App\Repository\AdministrateurRepository;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(
    repositoryClass: AdministrateurRepository::class
)]

class Administrateur extends Utilisateur
{
    public function __construct()
    {
        parent::__construct();
        $this->setRoles([
            'ROLE_ADMIN',
            'ROLE_CLIENT'
        ]);
    }

    public function getRoles(): array
    {
        $roles = parent::getRoles();

        $roles[] = 'ROLE_ADMIN';

        $roles[] = 'ROLE_CLIENT';

        return array_unique($roles);
    }
}