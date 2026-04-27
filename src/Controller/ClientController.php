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

#[Route('/api/clients')]
class ClientController extends AbstractController
{
    public function __construct(
        private ClientRepository $clientRepository,
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher // 🔥 ajout
    ) {}

    // ✅ GET ALL
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $clients = $this->clientRepository->findAll();
        $data = [];

        foreach ($clients as $c) {
            $data[] = [
                'id' => $c->getId(),
                'nom' => $c->getNom(),
                'email' => $c->getEmail(),
                'prenom' => $c->getPrenom(),
                'telephone' => $c->getTelephone()
            ];
        }

        return new JsonResponse($data);
    }

    // ✅ GET ONE
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $c = $this->clientRepository->find($id);

        if (!$c) {
            return new JsonResponse(['error' => 'Client not found'], 404);
        }

        return new JsonResponse([
            'id' => $c->getId(),
            'nom' => $c->getNom(),
            'email' => $c->getEmail(),
            'prenom' => $c->getPrenom(),
            'telephone' => $c->getTelephone()
        ]);
    }

    // ✅ CREATE
    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (
            !isset($data['nom']) ||
            !isset($data['email']) ||
            !isset($data['motDePasse'])
        ) {
            return new JsonResponse(['error' => 'Missing required fields'], 400);
        }

        if ($this->clientRepository->findOneBy(['email' => $data['email']])) {
            return new JsonResponse(['error' => 'Email already exists'], 400);
        }

        $client = new Client();
        $client->setNom($data['nom']);
        $client->setEmail($data['email']);

        // 🔥 CORRECTION ICI
        $hashedPassword = $this->passwordHasher->hashPassword(
            $client,
            $data['motDePasse']
        );
        $client->setPassword($hashedPassword);

        if (isset($data['prenom'])) {
            $client->setPrenom($data['prenom']);
        }

        if (isset($data['telephone'])) {
            $client->setTelephone($data['telephone']);
        }

        $this->entityManager->persist($client);
        $this->entityManager->flush();

        return new JsonResponse([
            'id' => $client->getId(),
            'message' => 'Client created successfully'
        ], 201);
    }

    // ✅ UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $client = $this->clientRepository->find($id);

        if (!$client) {
            return new JsonResponse(['error' => 'Client not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['nom'])) $client->setNom($data['nom']);
        if (isset($data['email'])) $client->setEmail($data['email']);
        if (isset($data['prenom'])) $client->setPrenom($data['prenom']);
        if (isset($data['telephone'])) $client->setTelephone($data['telephone']);

        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Client updated']);
    }

    // ✅ DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $client = $this->clientRepository->find($id);

        if (!$client) {
            return new JsonResponse(['error' => 'Client not found'], 404);
        }

        $this->entityManager->remove($client);
        $this->entityManager->flush();

        return new JsonResponse(['message' => 'Client deleted']);
    }
}