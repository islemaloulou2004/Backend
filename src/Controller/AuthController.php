<?php

namespace App\Controller;

use App\Entity\Client;
use App\Repository\ClientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AuthController extends AbstractController
{
    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
        ClientRepository $clientRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        // validation simple
        if (
            empty($data['email']) ||
            empty($data['password'])
        ) {
            return new JsonResponse([
                'error' => 'Email et mot de passe requis'
            ], 400);
        }

        // vérifier si existe déjà
        if ($clientRepository->findOneBy(['email' => $data['email']])) {
            return new JsonResponse([
                'error' => 'Email déjà utilisé'
            ], 400);
        }

        // créer user
        $client = new Client();
        $client->setEmail($data['email']);
        $client->setNom($data['nom'] ?? null);
        $client->setPrenom($data['prenom'] ?? null);
        $client->setTelephone($data['telephone'] ?? null);

        // hash password
        $hashedPassword = $passwordHasher->hashPassword($client, $data['password']);
        $client->setPassword($hashedPassword);

        $em->persist($client);
        $em->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Utilisateur créé'
        ], 201);
    }

    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(): JsonResponse
    {
        // ⚠️ Symfony gère automatiquement le login via security.yaml
        // Ici juste un message test

        return new JsonResponse([
            'message' => 'Login route (gérée par Symfony Security)'
        ]);
    }

    #[Route('/api/me', name: 'api_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user) {
            return new JsonResponse([
                'error' => 'Utilisateur non connecté'
            ], 401);
        }

        if (!$user instanceof Client) {
            return new JsonResponse([
                'error' => 'Type utilisateur invalide'
            ], 401);
        }

        return new JsonResponse([
            'success' => true,
            'donnees' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'roles' => $user->getRoles(),
                'nom' => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'telephone' => $user->getTelephone()
            ]
        ]);
    }
}