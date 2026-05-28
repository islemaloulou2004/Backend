<?php

namespace App\Controller;

use App\DTO\RegisterRequest;
use App\Entity\Client;
use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AuthController extends AbstractController
{
    private JWTTokenManagerInterface $jwtManager;

    public function __construct(JWTTokenManagerInterface $jwtManager)
    {
        $this->jwtManager = $jwtManager;
    }

    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
        UtilisateurRepository $utilisateurRepository,
        ValidatorInterface $validator
    ): JsonResponse {
        try {
            $data = json_decode($request->getContent(), true);

            // Validation simple
            if (empty($data['nom']) || empty($data['prenom']) || empty($data['email']) || empty($data['telephone']) || empty($data['password'])) {
                return new JsonResponse([
                    'error' => 'Tous les champs requis doivent être remplis'
                ], 400);
            }

            // Vérifier si l'email existe déjà
            if ($utilisateurRepository->findOneBy(['email' => $data['email']])) {
                return new JsonResponse([
                    'error' => 'Email déjà utilisé'
                ], 400);
            }

            // Vérifier si le téléphone existe déjà
            $fullPhone = ($data['countryCode'] ?? '+216') . $data['telephone'];
            if ($utilisateurRepository->findOneBy(['telephone' => $fullPhone])) {
                return new JsonResponse([
                    'error' => 'Numéro de téléphone déjà utilisé'
                ], 400);
            }

            // Créer l'utilisateur client
            $client = new Client();
            $client->setEmail($data['email']);
            $client->setNom($data['nom']);
            $client->setPrenom($data['prenom']);
            $client->setTelephone($fullPhone);

            // Hasher le mot de passe
            $hashedPassword = $passwordHasher->hashPassword($client, $data['password']);
            $client->setPassword($hashedPassword);

            // Valider l'entité
            $errors = $validator->validate($client);
            if (count($errors) > 0) {
                $errorMessages = [];
                foreach ($errors as $error) {
                    $errorMessages[] = $error->getPropertyPath() . ': ' . $error->getMessage();
                }
                return new JsonResponse([
                    'error' => 'Validation errors',
                    'details' => $errorMessages
                ], 400);
            }

            $em->persist($client);
            $em->flush();

            return new JsonResponse([
                'success' => true,
                'message' => 'Compte créé avec succès',
                'user' => [
                    'id' => $client->getId(),
                    'email' => $client->getEmail(),
                    'nom' => $client->getNom(),
                    'prenom' => $client->getPrenom(),
                    'telephone' => $client->getTelephone()
                ]
            ], 201);
        } catch (\Exception $e) {
            return new JsonResponse([
                'error' => 'Erreur lors de l\'inscription: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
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
            return new JsonResponse([
                'error' => 'Email et mot de passe requis'
            ], 400);
        }

        // trouver utilisateur
        $user = $utilisateurRepository->findOneBy(['email' => $data['email']]);
        
        if (!$user) {
            return new JsonResponse([
                'error' => 'Identifiants invalides'
            ], 401);
        }

        // vérifier si compte actif
        if (!$user->isActive()) {
            return new JsonResponse([
                'error' => 'Compte désactivé'
            ], 401);
        }

        // vérifier mot de passe
        if (!$passwordHasher->isPasswordValid($user, $data['password'])) {
            return new JsonResponse([
                'error' => 'Identifiants invalides'
            ], 401);
        }

        // Générer le JWT token manuellement
        $token = $this->jwtManager->create($user);
        
        return new JsonResponse([
            'success' => true,
            'message' => 'Login réussi',
            'token' => $token,
            'user' => [
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'nom' => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'roles' => $user->getRoles()
            ]
        ]);
    }

    #[Route('/api/me', name: 'api_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        $user = $this->getUser();
        
        if (!$user) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Utilisateur non connecté'
            ], 401);
        }

        // Transform user address fields to match frontend expected structure
        $address = null;
        if ($user->getAdresse() || $user->getVille() || $user->getCodePostal() || $user->getPays()) {
            $address = [
                [
                    'id' => $user->getId(), // Use user ID as address ID for single address
                    'user_id' => $user->getId(),
                    'title' => 'Adresse par défaut',
                    'street' => $user->getAdresse(),
                    'city' => $user->getVille(),
                    'pincode' => $user->getCodePostal(),
                    'country' => [
                        'id' => 1,
                        'name' => $user->getPays() ?? 'Tunisie'
                    ],
                    'country_id' => 1,
                    'country_code' => '216',
                    'phone' => $user->getTelephone(),
                    'state_id' => null,
                    'state' => null,
                    'type' => 'shipping',
                    'is_default' => true
                ]
            ];
        }

        return new JsonResponse([
            'success' => true,
            'data' => [
                'id' => $user->getId(),
                'name' => $user->getNom() . ' ' . $user->getPrenom(),
                'email' => $user->getEmail(),
                'phone' => $user->getTelephone(),
                'country_code' => '216',
                'role_id' => 1,
                'role_name' => 'Client',
                'status' => $user->isActive(),
                'email_verified_at' => $user->getCreatedAt()?->format('Y-m-d H:i:s'),
                'address' => $address,
                'point' => [
                    'balance' => 0
                ],
                'wallet' => [
                    'balance' => 0
                ],
                'orders_count' => 0,
                'is_approved' => $user->isActive(),
                'created_at' => $user->getCreatedAt()?->format('Y-m-d H:i:s'),
                'updated_at' => $user->getUpdatedAt()?->format('Y-m-d H:i:s'),
                // Include raw address fields for reference
                'nom' => $user->getNom(),
                'prenom' => $user->getPrenom(),
                'adresse' => $user->getAdresse(),
                'ville' => $user->getVille(),
                'codePostal' => $user->getCodePostal(),
                'pays' => $user->getPays()
            ]
        ]);
    }

    #[Route('/api/forgot-password', name: 'api_forgot_password', methods: ['POST'])]
    public function forgotPassword(
        Request $request,
        UtilisateurRepository $utilisateurRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['email'])) {
            return new JsonResponse([
                'error' => 'Email requis'
            ], 400);
        }

        $user = $utilisateurRepository->findOneBy(['email' => $data['email']]);

        // Toujours retourner succès pour éviter l'énumération d'emails
        if (!$user) {
            return new JsonResponse([
                'success' => true,
                'message' => 'Si cet email existe, un lien de réinitialisation a été envoyé'
            ]);
        }

        // TODO: Implémenter l'envoi d'email avec token de réinitialisation
        // Pour l'instant, on simule l'envoi
        
        return new JsonResponse([
            'success' => true,
            'message' => 'Un lien de réinitialisation a été envoyé à votre email'
        ]);
    }

    #[Route('/api/reset-password', name: 'api_reset_password', methods: ['POST'])]
    public function resetPassword(
        Request $request,
        UtilisateurRepository $utilisateurRepository,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $em
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['token']) || empty($data['password'])) {
            return new JsonResponse([
                'error' => 'Token et mot de passe requis'
            ], 400);
        }

        // TODO: Vérifier le token de réinitialisation
        // Pour l'instant, on simule
        
        return new JsonResponse([
            'success' => true,
            'message' => 'Mot de passe réinitialisé avec succès'
        ]);
    }

    #[Route('/api/logout', name: 'api_logout', methods: ['POST'])]
    public function logout(): JsonResponse
    {
        // JWT est stateless, donc pas de logout côté serveur nécessaire
        // Le client doit simplement supprimer le token
        return new JsonResponse([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ]);
    }
}