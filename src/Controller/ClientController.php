<?php

namespace App\Controller;

use App\Entity\Client;

use App\Repository\ClientRepository;

use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\JsonResponse;

use Symfony\Component\HttpFoundation\Request;

use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/clients')]

class ClientController
extends AbstractController
{
    // =========================================
    // LIST CLIENTS
    // =========================================

    #[Route(
        '',
        methods: ['GET']
    )]

    public function index(
        ClientRepository $clientRepository
    ): JsonResponse {

        $clients =
            $clientRepository->findAll();

        $data = [];

        foreach ($clients as $client) {

            $data[] = [

                'id' =>
                    $client->getId(),

                'nom' =>
                    $client->getNom(),

                'prenom' =>
                    $client->getPrenom(),

                'email' =>
                    $client->getEmail(),

                'telephone' =>
                    $client->getTelephone(),

                'adresse' =>
                    $client->getAdresse(),

                'codePostal' =>
                    $client->getCodePostal(),

                'pays' =>
                    $client->getPays(),

                'isActive' =>
                    $client->isActive(),

                'dateNaissance' =>

                    $client->getDateNaissance()

                    ? $client
                        ->getDateNaissance()
                        ->format('Y-m-d')

                    : null,

                'roles' =>
                    $client->getRoles()
            ];
        }

        return $this->json($data);
    }

    // =========================================
    // SHOW CLIENT
    // =========================================

    #[Route(
        '/{id}',
        methods: ['GET']
    )]

    public function show(
        Client $client
    ): JsonResponse {

        return $this->json([

            'id' =>
                $client->getId(),

            'nom' =>
                $client->getNom(),

            'prenom' =>
                $client->getPrenom(),

            'email' =>
                $client->getEmail(),

            'telephone' =>
                $client->getTelephone(),

            'adresse' =>
                $client->getAdresse(),

            'codePostal' =>
                $client->getCodePostal(),

            'pays' =>
                $client->getPays(),

            'isActive' =>
                $client->isActive(),

            'dateNaissance' =>

                $client->getDateNaissance()

                ? $client
                    ->getDateNaissance()
                    ->format('Y-m-d')

                : null,

            'roles' =>
                $client->getRoles()
        ]);
    }

    // =========================================
    // CREATE CLIENT
    // =========================================

    #[Route(
        '',
        methods: ['POST']
    )]

    public function create(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher
    ): JsonResponse {

        $data = json_decode(
            $request->getContent(),
            true
        );

        $client = new Client();

        $client->setNom(
            $data['nom'] ?? ''
        );

        $client->setPrenom(
            $data['prenom'] ?? ''
        );

        $client->setEmail(
            $data['email'] ?? ''
        );

        $client->setTelephone(
            $data['telephone'] ?? null
        );

        $client->setAdresse(
            $data['adresse'] ?? null
        );

        $client->setCodePostal(
            $data['codePostal'] ?? null
        );

        $client->setPays(
            $data['pays'] ?? null
        );

        $client->setIsActive(
            true
        );

        // PASSWORD

        $hashedPassword =
            $passwordHasher->hashPassword(
                $client,
                $data['password']
                ?? '123456'
            );

        $client->setPassword(
            $hashedPassword
        );

        // DATE

        if (!empty($data['dateNaissance'])) {

            $client->setDateNaissance(

                new \DateTimeImmutable(
                    $data['dateNaissance']
                )
            );
        }

        $em->persist($client);

        $em->flush();

        return $this->json([

            'message' =>
                'Client créé avec succès'
        ], 201);
    }

    // =========================================
    // UPDATE CLIENT
    // =========================================

    #[Route(
        '/{id}',
        methods: ['PUT']
    )]

    public function update(
        Request $request,
        Client $client,
        EntityManagerInterface $em
    ): JsonResponse {

        $data = json_decode(
            $request->getContent(),
            true
        );

        $client->setNom(
            $data['nom']
            ?? $client->getNom()
        );

        $client->setPrenom(
            $data['prenom']
            ?? $client->getPrenom()
        );

        $client->setEmail(
            $data['email']
            ?? $client->getEmail()
        );

        $client->setTelephone(
            $data['telephone']
            ?? $client->getTelephone()
        );

        $client->setAdresse(
            $data['adresse']
            ?? $client->getAdresse()
        );

        $client->setCodePostal(
            $data['codePostal']
            ?? $client->getCodePostal()
        );

        $client->setPays(
            $data['pays']
            ?? $client->getPays()
        );

        if (!empty($data['dateNaissance'])) {

            $client->setDateNaissance(

                new \DateTimeImmutable(
                    $data['dateNaissance']
                )
            );
        }

        $em->flush();

        return $this->json([

            'message' =>
                'Client modifié avec succès'
        ]);
    }

    // =========================================
    // DELETE CLIENT
    // =========================================

    #[Route(
        '/{id}',
        methods: ['DELETE']
    )]

    public function delete(
        Client $client,
        EntityManagerInterface $em
    ): JsonResponse {

        $em->remove($client);

        $em->flush();

        return $this->json([

            'message' =>
                'Client supprimé avec succès'
        ]);
    }
}