<?php

namespace App\Service;

use App\Entity\Utilisateur;
use App\Entity\Client;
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
     * 📝 CREATE CLIENT (héritage)
     */
    public function createUser(array $data): Client
    {
        // Vérifier email
        if ($this->userRepository->findByEmail($data['email'])) {
            throw new \Exception("Email already exists");
        }

        // 👉 ON CRÉE DIRECTEMENT UN CLIENT
        $client = new Client();

        $client->setNom($data['nom']);
        $client->setEmail($data['email']);
        $client->setRole('ROLE_USER');

        // password
        $hashedPassword = $this->passwordHasher->hashPassword($client, $data['password']);
        $client->setPassword($hashedPassword);

        // champs spécifiques
        if (isset($data['prenom'])) {
            $client->setPrenom($data['prenom']);
        }

        if (isset($data['telephone'])) {
            $client->setTelephone($data['telephone']);
        }

        $this->em->persist($client);
        $this->em->flush();

        return $client;
    }

    /**
     * 👤 GET PROFILE
     */
    public function getProfile(Utilisateur $user): array
    {
        return [
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'roles' => $user->getRoles(),

            // si c’est un Client
            'prenom' => $user instanceof Client ? $user->getPrenom() : null,
            'telephone' => $user instanceof Client ? $user->getTelephone() : null
        ];
    }

    /**
     * 🔍 FIND USER BY EMAIL
     */
    public function findByEmail(string $email): ?Utilisateur
    {
        return $this->userRepository->findByEmail($email);
    }

    /**
     * 🗑️ DELETE USER
     */
    public function deleteUser(Utilisateur $user): void
    {
        $this->em->remove($user);
        $this->em->flush();
    }
}