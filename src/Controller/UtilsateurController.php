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

#[Route('/api/utilisateurs')]
class UtilisateurController extends AbstractController
{
    public function __construct(
        private UtilisateurRepository $repository,
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    // ✅ GET ALL
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $users = $this->repository->findAll();

        $data = array_map(fn($user) => [
            'id' => $user->getId(),
            'nom' => $user->getNom(),
            'email' => $user->getEmail(),
            'phone' => $user->getPhone(),
            'roles' => $user->getRoles()
        ], $users);

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    // ✅ GET ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $user = $this->repository->find($id);

        if (!$user) {
            return $this->json([
                'success' => false,
                'error' => 'Utilisateur introuvable'
            ], 404);
        }

        return $this->json([
            'success' => true,
            'data' => [
                'id' => $user->getId(),
                'nom' => $user->getNom(),
                'email' => $user->getEmail(),
                'phone' => $user->getPhone(),
                'roles' => $user->getRoles()
            ]
        ]);
    }

    // ✅ UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $user = $this->repository->find($id);

        if (!$user) {
            return $this->json([
                'success' => false,
                'error' => 'Utilisateur introuvable'
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['nom'])) $user->setNom($data['nom']);
        if (isset($data['email'])) $user->setEmail($data['email']);
        if (isset($data['phone'])) $user->setPhone($data['phone']);

        if (!empty($data['password'])) {
            $user->setPassword(
                $this->passwordHasher->hashPassword($user, $data['password'])
            );
        }

        $this->em->flush();

        return $this->json([
            'success' => true,
            'message' => 'Utilisateur modifié'
        ]);
    }

    // ✅ DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $user = $this->repository->find($id);

        if (!$user) {
            return $this->json([
                'success' => false,
                'error' => 'Utilisateur introuvable'
            ], 404);
        }

        $this->em->remove($user);
        $this->em->flush();

        return $this->json([
            'success' => true,
            'message' => 'Utilisateur supprimé'
        ]);
    }
}