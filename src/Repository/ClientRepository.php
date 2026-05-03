<?php

namespace App\Repository;

use App\Entity\Client;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ClientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }

    public function findClients()
    {
        $users = $this->findAll();

        return array_filter($users, function ($user) {
            return !in_array('ROLE_ADMIN', $user->getRoles());
        });
    }

    public function findAdmins()
    {
        $users = $this->findAll();

        return array_filter($users, function ($user) {
            return in_array('ROLE_ADMIN', $user->getRoles());
        });
    }
}