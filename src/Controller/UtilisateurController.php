<?php

namespace App\Controller;

use App\Entity\Client;
use App\Repository\UtilisateurRepository;

use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/utilisateurs')]
class UtilisateurController extends AbstractController
{
    // =========================
    // GET ALL USERS
    // =========================

    #[Route('', methods: ['GET'])]

    public function index(
        UtilisateurRepository $repo
    ): JsonResponse {

        $users = $repo->findAll();

        $data = [];

        foreach ($users as $user) {

            $data[] = [

                'id' => $user->getId(),

                'nom' => $user->getNom(),

                'prenom' => $user->getPrenom(),

                'email' => $user->getEmail(),

                'telephone' => $user->getTelephone(),

                'ville' => $user->getVille(),

                'adresse' => $user->getAdresse(),

                'codePostal' => $user->getCodePostal(),

                'pays' => $user->getPays(),

                'roles' => $user->getRoles(),

                'isActive' => $user->isActive(),

                'createdAt' => $user->getCreatedAt()?->format('Y-m-d H:i:s')
            ];
        }

        return $this->json($data);
    }

    // =========================
    // GET ONE USER
    // =========================

    #[Route('/{id}', methods: ['GET'])]

    public function show(
        int $id,
        UtilisateurRepository $repo
    ): JsonResponse {

        $user = $repo->find($id);

        if (!$user) {

            return $this->json([

                'success' => false,

                'message' => 'Utilisateur introuvable'

            ], 404);
        }

        return $this->json([

            'id' => $user->getId(),

            'nom' => $user->getNom(),

            'prenom' => $user->getPrenom(),

            'email' => $user->getEmail(),

            'telephone' => $user->getTelephone(),

            'ville' => $user->getVille(),

            'adresse' => $user->getAdresse(),

            'codePostal' => $user->getCodePostal(),

            'pays' => $user->getPays(),

            'roles' => $user->getRoles(),

            'isActive' => $user->isActive(),

            'createdAt' => $user->getCreatedAt()?->format('Y-m-d H:i:s')
        ]);
    }

    // =========================
    // CREATE USER
    // =========================

    #[Route('', methods: ['POST'])]

    public function create(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {

        $data = json_decode(
            $request->getContent(),
            true
        );

        // =========================
        // VALIDATION
        // =========================

        if (
            empty($data['nom']) ||
            empty($data['prenom']) ||
            empty($data['email']) ||
            empty($data['password'])
        ) {

            return $this->json([

                'success' => false,

                'message' => 'Champs obligatoires manquants'

            ], 400);
        }

        // =========================
        // CHECK EMAIL
        // =========================

        $existingUser = $em
            ->getRepository(Client::class)
            ->findOneBy([

                'email' => $data['email']
            ]);

        if ($existingUser) {

            return $this->json([

                'success' => false,

                'message' => 'Email déjà utilisé'

            ], 400);
        }

        // =========================
        // CREATE USER
        // =========================

        $user = new Client();

        $user->setNom(
            $data['nom']
        );

        $user->setPrenom(
            $data['prenom']
        );

        $user->setEmail(
            $data['email']
        );

        $user->setPassword(

            password_hash(
                $data['password'],
                PASSWORD_BCRYPT
            )
        );

        $user->setTelephone(
            $data['telephone'] ?? null
        );

        $user->setVille(
            $data['ville'] ?? null
        );

        $user->setAdresse(
            $data['adresse'] ?? null
        );

        $user->setCodePostal(
            $data['codePostal'] ?? null
        );

        $user->setPays(
            $data['pays'] ?? null
        );

        $user->setRoles(
            $data['roles']
            ?? ['ROLE_CLIENT']
        );

        $user->setIsActive(true);

        $em->persist($user);

        $em->flush();

        return $this->json([

            'success' => true,

            'message' => 'Utilisateur créé avec succès'

        ], 201);
    }

    // =========================
    // UPDATE USER
    // =========================

    #[Route('/{id}', methods: ['PUT'])]

    public function update(
        int $id,
        Request $request,
        UtilisateurRepository $repo,
        EntityManagerInterface $em
    ): JsonResponse {

        $user = $repo->find($id);

        if (!$user) {

            return $this->json([

                'success' => false,

                'message' => 'Utilisateur introuvable'

            ], 404);
        }

        $data = json_decode(
            $request->getContent(),
            true
        );

        if (isset($data['nom'])) {

            $user->setNom($data['nom']);
        }

        if (isset($data['prenom'])) {

            $user->setPrenom($data['prenom']);
        }

        if (isset($data['email'])) {

            $user->setEmail($data['email']);
        }

        if (isset($data['telephone'])) {

            $user->setTelephone($data['telephone']);
        }

        if (isset($data['ville'])) {

            $user->setVille($data['ville']);
        }

        if (isset($data['adresse'])) {

            $user->setAdresse($data['adresse']);
        }

        if (isset($data['codePostal'])) {

            $user->setCodePostal($data['codePostal']);
        }

        if (isset($data['pays'])) {

            $user->setPays($data['pays']);
        }

        if (isset($data['roles'])) {

            $user->setRoles($data['roles']);
        }

        if (isset($data['isActive'])) {

            $user->setIsActive($data['isActive']);
        }

        if (
            isset($data['password']) &&
            !empty($data['password'])
        ) {

            $user->setPassword(

                password_hash(
                    $data['password'],
                    PASSWORD_BCRYPT
                )
            );
        }

        $user->setUpdatedAt(
            new \DateTime()
        );

        $em->flush();

        return $this->json([

            'success' => true,

            'message' => 'Utilisateur modifié avec succès'
        ]);
    }

    // =========================================
    // UPDATE CURRENT USER (ME)
    // =========================================

    #[Route('/me', methods: ['PUT'])]

    public function updateMe(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user) {

            return $this->json([

                'success' => false,

                'message' => 'Utilisateur non connecté'

            ], 401);
        }

        $data = json_decode(
            $request->getContent(),
            true
        );

        if (isset($data['adresse'])) {

            $user->setAdresse($data['adresse']);
        }

        if (isset($data['ville'])) {

            $user->setVille($data['ville']);
        }

        if (isset($data['codePostal'])) {

            $user->setCodePostal($data['codePostal']);
        }

        if (isset($data['pays'])) {

            $user->setPays($data['pays']);
        }

        if (isset($data['telephone'])) {

            $user->setTelephone($data['telephone']);
        }

        $user->setUpdatedAt(
            new \DateTime()
        );

        $em->flush();

        return $this->json([

            'success' => true,

            'message' => 'Adresse mise à jour avec succès'
        ]);
    }

    // =========================
    // DELETE USER
    // =========================

    #[Route('/{id}', methods: ['DELETE'])]

    public function delete(
        int $id,
        UtilisateurRepository $repo,
        EntityManagerInterface $em
    ): JsonResponse {

        $user = $repo->find($id);

        if (!$user) {

            return $this->json([

                'success' => false,

                'message' => 'Utilisateur introuvable'

            ], 404);
        }

        $em->remove($user);

        $em->flush();

        return $this->json([

            'success' => true,

            'message' => 'Utilisateur supprimé avec succès'
        ]);
    }
}