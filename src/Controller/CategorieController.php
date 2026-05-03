<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/categories')]
class CategorieController extends AbstractController
{
    public function __construct(
        private CategorieRepository $repo,
        private EntityManagerInterface $em
    ) {}

    #[Route('', methods: ['GET', 'OPTIONS'])]
    public function index(): Response
    {
        $categories = $this->repo->findAll();

        $data = [];
        foreach ($categories as $cat) {
            $data[] = [
                'id' => $cat->getId(),
                'nom' => $cat->getNom(),
                'description' => $cat->getDescription(),
                'status' => $cat->getStatus(),
                'createdAt' => $cat->getCreatedAt() ? $cat->getCreatedAt()->format('Y-m-d H:i:s') : null
            ];
        }

        return new JsonResponse([
            'member' => $data
        ]);
    }

    #[Route('', methods: ['POST', 'OPTIONS'])]
    public function create(Request $request): JsonResponse
    {
        // Vérifier le contenu JSON
        $content = $request->getContent();
        if (empty($content)) {
            return new JsonResponse(['error' => 'Empty request body'], 400);
        }

        $data = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['error' => 'Invalid JSON: ' . json_last_error_msg()], 400);
        }

        $categorie = new \App\Entity\Categorie();
        $categorie->setNom($data['nom']);
        $categorie->setDescription($data['description'] ?? null);
        $categorie->setStatus($data['status'] ?? true);
        $categorie->setCreatedAt(new \DateTime());

        $this->em->persist($categorie);
        $this->em->flush();

        return new JsonResponse([
            'id' => $categorie->getId(),
            'nom' => $categorie->getNom(),
            'description' => $categorie->getDescription(),
            'status' => $categorie->getStatus(),
            'createdAt' => $categorie->getCreatedAt()->format('Y-m-d H:i:s')
        ], 201);
    }

    #[Route('/{id}', methods: ['GET', 'OPTIONS'])]
    public function show(int $id): JsonResponse
    {
        $cat = $this->repo->find($id);

        if (!$cat) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        return new JsonResponse([
            'id' => $cat->getId(),
            'nom' => $cat->getNom(),
            'description' => $cat->getDescription(),
            'status' => $cat->getStatus(),
            'createdAt' => $cat->getCreatedAt() ? $cat->getCreatedAt()->format('Y-m-d H:i:s') : null
        ]);
    }

    #[Route('/{id}', methods: ['PUT', 'OPTIONS'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $cat = $this->repo->find($id);

        if (!$cat) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        // Vérifier le contenu JSON
        $content = $request->getContent();
        if (empty($content)) {
            return new JsonResponse(['error' => 'Empty request body'], 400);
        }

        $data = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return new JsonResponse(['error' => 'Invalid JSON: ' . json_last_error_msg()], 400);
        }

        if (!empty($data['nom'])) {
            $cat->setNom($data['nom']);
        }

        if (isset($data['description'])) {
            $cat->setDescription($data['description']);
        }

        if (isset($data['status'])) {
            $cat->setStatus($data['status']);
        }

        $this->em->flush();

        return new JsonResponse([
            'id' => $cat->getId(),
            'nom' => $cat->getNom(),
            'description' => $cat->getDescription(),
            'status' => $cat->getStatus(),
            'createdAt' => $cat->getCreatedAt() ? $cat->getCreatedAt()->format('Y-m-d H:i:s') : null
        ]);
    }

    #[Route('/{id}', methods: ['DELETE', 'OPTIONS'])]
    public function delete(int $id): JsonResponse
    {
        $cat = $this->repo->find($id);

        if (!$cat) {
            return new JsonResponse(['error' => 'Not found'], 404);
        }

        $this->em->remove($cat);
        $this->em->flush();

        return new JsonResponse(['success' => true]);
    }
}
