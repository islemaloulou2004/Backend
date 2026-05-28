<?php

namespace App\Entity;

use App\Repository\ClientRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(
    repositoryClass: ClientRepository::class
)]
class Client extends Utilisateur
{

    public function __construct()
    {
        parent::__construct();

        $this->setRoles([
            'ROLE_CLIENT'
        ]);
    }

    public function getRoles(): array
    {
        $roles = parent::getRoles();

        $roles[] = 'ROLE_CLIENT';

        return array_unique($roles);
    }

}