<?php

namespace App\Service;

use App\Entity\Client;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AuthService
{
    public function __construct(
        private ClientRepository $userRepository,
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    // 🔥 REGISTER
    public function register(string $email, string $password): array
    {
        // vérifier si email existe
        if ($this->userRepository->findOneBy(['email' => $email])) {
            throw new \Exception("Email déjà utilisé");
        }

        $user = new Client();
        $user->setEmail($email);

        // hash password
        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
        $user->setPassword($hashedPassword);

        $this->em->persist($user);
        $this->em->flush();

        return [
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'roles' => $user->getRoles()
        ];
    }

    // 🔥 LOGIN (MANQUAIT → ERREUR)
    public function login(string $email, string $password): ?array
    {
        $user = $this->userRepository->findOneBy(['email' => $email]);

        if (!$user) {
            return null;
        }

        // vérifier mot de passe
        if (!$this->passwordHasher->isPasswordValid($user, $password)) {
            return null;
        }

        return [
            'token' => base64_encode($user->getEmail()), // ⚠️ temporaire
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'roles' => $user->getRoles()
            ]
        ];
    }
}