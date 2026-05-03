<?php

namespace App\Service;

use App\Entity\Client;
use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UtilisateurService
{
    public function __construct(
        private UtilisateurRepository $userRepository,
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    /**
     * 📝 CREATE USER + CLIENT
     */
    public function createUser(array $data): Client
    {
        // Vérifier email
        if ($this->userRepository->findOneBy(['email' => $data['email']])) {
            throw new \Exception("Email already exists");
        }

        // 🔐 1. UTILISATEUR (auth)
        $user = new Utilisateur();
        $user->setEmail($data['email']);
        $user->setNom($data['nom']);
        $user->setRoles(['ROLE_USER']);

        $hashedPassword = $this->passwordHasher->hashPassword($user, $data['password']);
        $user->setPassword($hashedPassword);

        // 👤 2. CLIENT (profil)
        $client = new Client();
        $client->setNom($data['nom']);

        if (!empty($data['prenom'])) {
            $client->setPrenom($data['prenom']);
        }

        if (!empty($data['telephone'])) {
            $client->setTelephone($data['telephone']);
        }

        // 🔗 RELATION
        $client->setUtilisateur($user);

        $this->em->persist($user);
        $this->em->persist($client);
        $this->em->flush();

        return $client;
    }

    /**
     * 👤 GET PROFILE
     */
    public function getProfile(Client $client): array
    {
        $user = $client->getUtilisateur();

        return [
            'id' => $client->getId(),
            'email' => $user->getEmail(),
            'roles' => $user->getRoles(),
            'nom' => $client->getNom(),
            'prenom' => $client->getPrenom(),
            'telephone' => $client->getTelephone(),
        ];
    }

    /**
     * 🔍 FIND USER BY EMAIL
     */
    public function findByEmail(string $email): ?Utilisateur
    {
        return $this->userRepository->findOneBy(['email' => $email]);
    }

    /**
     * 🗑️ DELETE USER
     */
    public function deleteUser(Client $client): void
    {
        $user = $client->getUtilisateur();

        $this->em->remove($client);
        $this->em->remove($user);
        $this->em->flush();
    }
}