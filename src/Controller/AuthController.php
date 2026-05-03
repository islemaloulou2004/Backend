<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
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
        UtilisateurRepository $utilisateurRepository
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
        if ($utilisateurRepository->findOneBy(['email' => $data['email']])) {
            return new JsonResponse([
                'error' => 'Email déjà utilisé'
            ], 400);
        }

        // créer utilisateur
        $utilisateur = new Utilisateur();
        $utilisateur->setEmail($data['email']);
        $utilisateur->setNom($data['nom'] ?? 'User');
        $utilisateur->setRoles(['ROLE_USER']);

        // hash password
        $hashedPassword = $passwordHasher->hashPassword($utilisateur, $data['password']);
        $utilisateur->setPassword($hashedPassword);

        $em->persist($utilisateur);
        $em->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Utilisateur créé'
        ], 201);
    }

    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(
        Request $request,
        UtilisateurRepository $utilisateurRepository,
        UserPasswordHasherInterface $passwordHasher
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        // validation
        if (empty($data['email']) || empty($data['password'])) {
            return new JsonResponse(['error' => 'Email et mot de passe requis'], 400);
        }

        // trouver utilisateur
        $user = $utilisateurRepository->findOneBy(['email' => $data['email']]);
        
        if (!$user) {
            return new JsonResponse(['error' => 'Invalid credentials.'], 401);
        }

        // vérifier mot de passe
        if (!$passwordHasher->isPasswordValid($user, $data['password'])) {
            return new JsonResponse(['error' => 'Invalid credentials.'], 401);
        }

        // générer token simple (pour test)
        $token = base64_encode(json_encode([
            'user_id' => $user->getId(),
            'email' => $user->getEmail(),
            'exp' => time() + 3600 // expire dans 1h
        ]));

        return new JsonResponse([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'nom' => $user->getNom()
            ]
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