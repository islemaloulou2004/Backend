<?php

namespace App\Controller;

use App\Entity\SocieteLivraison;
use App\Repository\SocieteLivraisonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/societes-livraison')]
class SocieteLivraisonController extends AbstractController
{
    public function __construct(
        private SocieteLivraisonRepository $societeLivraisonRepository,
        private EntityManagerInterface $entityManager
    ) {}

    #[Route('', name: 'api_societes_livraison_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $societes = $this->societeLivraisonRepository->findAll();
        $data = [];
        
        foreach ($societes as $societe) {
            $data[] = [
                'id' => $societe->getId(),
                'nomSociete' => $societe->getNomSociete(),
                'telephone' => $societe->getTelephone(),
                'siege' => $societe->getSiege(),
            ];
        }
        
        return new JsonResponse($data);
    }

    #[Route('/{id}', name: 'api_societes_livraison_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $societe = $this->societeLivraisonRepository->find($id);
        
        if (!$societe) {
            return new JsonResponse(['error' => 'SocieteLivraison not found'], Response::HTTP_NOT_FOUND);
        }
        
        return new JsonResponse([
            'id' => $societe->getId(),
            'nomSociete' => $societe->getNomSociete(),
            'telephone' => $societe->getTelephone(),
            'siege' => $societe->getSiege(),
        ]);
    }

    #[Route('', name: 'api_societes_livraison_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        $societe = new SocieteLivraison();
        $societe->setNomSociete($data['nomSociete']);
        $societe->setTelephone($data['telephone']);
        $societe->setSiege($data['siege']);
        
        $this->entityManager->persist($societe);
        $this->entityManager->flush();
        
        return new JsonResponse([
            'id' => $societe->getId(),
            'message' => 'SocieteLivraison created successfully'
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_societes_livraison_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $societe = $this->societeLivraisonRepository->find($id);
        
        if (!$societe) {
            return new JsonResponse(['error' => 'SocieteLivraison not found'], Response::HTTP_NOT_FOUND);
        }
        
        $data = json_decode($request->getContent(), true);
        
        if (isset($data['nomSociete'])) $societe->setNomSociete($data['nomSociete']);
        if (isset($data['telephone'])) $societe->setTelephone($data['telephone']);
        if (isset($data['siege'])) $societe->setSiege($data['siege']);
        
        $this->entityManager->flush();
        
        return new JsonResponse(['message' => 'SocieteLivraison updated successfully']);
    }

    #[Route('/{id}', name: 'api_societes_livraison_delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $societe = $this->societeLivraisonRepository->find($id);
        
        if (!$societe) {
            return new JsonResponse(['error' => 'SocieteLivraison not found'], Response::HTTP_NOT_FOUND);
        }
        
        $this->entityManager->remove($societe);
        $this->entityManager->flush();
        
        return new JsonResponse(['message' => 'SocieteLivraison deleted successfully']);
    }

    #[Route('/name/{name}', name: 'api_societes_livraison_by_name', methods: ['GET'])]
    public function findByName(string $name): JsonResponse
    {
        $societe = $this->societeLivraisonRepository->findByName($name);
        
        if (!$societe) {
            return new JsonResponse(['error' => 'SocieteLivraison not found'], Response::HTTP_NOT_FOUND);
        }
        
        return new JsonResponse([
            'id' => $societe->getId(),
            'nomSociete' => $societe->getNomSociete(),
            'telephone' => $societe->getTelephone(),
            'siege' => $societe->getSiege(),
        ]);
    }

    #[Route('/search/{nom}', name: 'api_societes_livraison_search', methods: ['GET'])]
    public function searchByNom(string $nom): JsonResponse
    {
        $societes = $this->societeLivraisonRepository->searchByNom($nom);
        $data = [];
        
        foreach ($societes as $societe) {
            $data[] = [
                'id' => $societe->getIdSociete(),
                'nomSociete' => $societe->getNomSociete(),
                'telephone' => $societe->getTelephone(),
                'siege' => $societe->getSiege(),
            ];
        }
        
        return new JsonResponse($data);
    }
}
