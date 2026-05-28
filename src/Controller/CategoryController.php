<?php

namespace App\Controller;

use App\Entity\Categorie;

use App\Repository\CategorieRepository;
use App\Repository\ProduitRepository;

use Doctrine\ORM\EntityManagerInterface;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Psr\Log\LoggerInterface;

#[Route('/api')]

class CategoryController extends AbstractController
{
    public function __construct(

        private CategorieRepository $categorieRepository,

        private ProduitRepository $produitRepository,

        private EntityManagerInterface $em,

        private LoggerInterface $logger

    ) {}

    // =====================================================
    // GET ALL CATEGORIES
    // =====================================================

    #[Route('/categories', methods: ['GET'])]
    #[IsGranted('PUBLIC_ACCESS')]

    public function index(): JsonResponse
    {
        try {
            $categories =
                $this->categorieRepository->findAll();

            $data = [];

            foreach ($categories as $cat) {

                $createdAt = $cat->getCreatedAt();
                $createdAtFormatted = $createdAt ? $createdAt->format('Y-m-d H:i:s') : null;

                $data[] = [

                    'id' =>
                        $cat->getId(),

                    // IMPORTANT
                    'nom' =>
                        $cat->getNom(),

                    'slug' =>
                        $cat->getSlug(),

                    'description' =>
                        $cat->getDescription(),

                    'image' =>

                        $cat->getImage()
                            ? 'http://127.0.0.1:8000/uploads/categories/' . $cat->getImage()
                            : null,

                    'status' =>
                        $cat->getStatus(),

                    // IMPORTANT
                    'created_at' => $createdAtFormatted
                ];
            }

            return $this->json([

                'categories' => $data,

                'total' => count($data)
            ]);
        } catch (\Exception $e) {
            $this->logger->error('Category index error: ' . $e->getMessage());
            return $this->json(['error' => $e->getMessage()], 500);
        }
    }

    // =====================================================
    // GET CATEGORY BY ID
    // =====================================================

    #[Route('/categories/{id}', methods: ['GET'])]

    public function show(
        Categorie $categorie
    ): JsonResponse {

        return $this->json([

            'id' =>
                $categorie->getId(),

            'nom' =>
                $categorie->getNom(),

            'slug' =>
                $categorie->getSlug(),

            'description' =>
                $categorie->getDescription(),

            'image' =>

                $categorie->getImage()
                    ? 'http://127.0.0.1:8000/uploads/categories/' . $categorie->getImage()
                    : null,

            'status' =>
                $categorie->getStatus(),

            'created_at' =>

                $categorie->getCreatedAt()

                    ?->format('Y-m-d H:i:s')
        ]);
    }

    // =====================================================
    // CREATE CATEGORY
    // =====================================================

    #[Route('/categories', methods: ['POST'])]

    public function createCategory(
        Request $request
    ): JsonResponse {

        $categorie = new Categorie();

        // Gérer multipart/form-data pour l'upload
        $file = $request->files->get('imageFile');
        $this->logger->info('FILE: ' . ($file ? 'YES' : 'NO'));
        $this->logger->info('REQUEST DATA: ' . print_r($request->request->all(), true));
        
        if ($file) {
            try {
                // Upload manuel du fichier
                $extension = $file->getClientOriginalExtension();
                $filename = uniqid() . '.' . $extension;
                $uploadDir = __DIR__ . '/../../public/uploads/categories';
                $this->logger->info('UPLOAD DIR: ' . $uploadDir);
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $file->move($uploadDir, $filename);
                $categorie->setImage($filename);
                $this->logger->info('FILE SAVED: ' . $filename);
            } catch (\Exception $e) {
                $this->logger->error('UPLOAD ERROR: ' . $e->getMessage());
                return $this->json(['error' => 'Upload failed: ' . $e->getMessage()], 500);
            }
            
            // Traiter les autres champs depuis FormData
            $categorie->setNom($request->request->get('nom'));
            $categorie->setSlug($request->request->get('slug') ?? '');
            $categorie->setDescription($request->request->get('description') ?? '');
            $status = $request->request->get('status');
            $categorie->setStatus($status === 'true' || $status === true);
        } else {
            // JSON ou sans fichier
            $content = $request->getContent();
            $this->logger->info('REQUEST CONTENT: ' . $content);
            $data = json_decode($content, true);

            if ($data && isset($data['nom'])) {
                $categorie->setNom($data['nom']);
                $categorie->setSlug($data['slug'] ?? '');
                $categorie->setDescription($data['description'] ?? '');
                $categorie->setStatus($data['status'] ?? true);
                
                $imageData = $data['image'] ?? null;
                if ($imageData !== null) {
                    if (str_contains($imageData, '/uploads/')) {
                        $parts = explode('/uploads/', $imageData);
                        $imageData = end($parts);
                        if (str_contains($imageData, '/')) {
                            $subParts = explode('/', $imageData);
                            $imageData = end($subParts);
                        }
                    }
                }
                $categorie->setImage($imageData);
            } else {
                // Fallback: essayer de lire depuis request
                $categorie->setNom($request->request->get('nom') ?? $categorie->getNom());
                $categorie->setSlug($request->request->get('slug') ?? $categorie->getSlug());
                $categorie->setDescription($request->request->get('description') ?? $categorie->getDescription());
                $status = $request->request->get('status');
                if ($status !== null) {
                    $categorie->setStatus($status === 'true' || $status === true);
                }
            }
        }

        $this->em->persist($categorie);

        $this->em->flush();

        return $this->json([

            'message' =>
                'Catégorie créée avec succès'

        ], 201);
    }

    // =====================================================
    // UPDATE CATEGORY
    // =====================================================

    #[Route('/categories/{id}', methods: ['PUT'])]

    public function updateCategory(

        Request $request,

        Categorie $categorie

    ): JsonResponse {

        // Gérer multipart/form-data pour l'upload
        $file = $request->files->get('imageFile');
        $this->logger->info('UPDATE FILE: ' . ($file ? 'YES' : 'NO'));
        $this->logger->info('UPDATE REQUEST DATA: ' . print_r($request->request->all(), true));
        
        if ($file) {
            try {
                // Upload manuel du fichier
                $extension = $file->getClientOriginalExtension();
                $filename = uniqid() . '.' . $extension;
                $uploadDir = __DIR__ . '/../../public/uploads/categories';
                $this->logger->info('UPDATE UPLOAD DIR: ' . $uploadDir);
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $file->move($uploadDir, $filename);
                $categorie->setImage($filename);
                $this->logger->info('UPDATE FILE SAVED: ' . $filename);
            } catch (\Exception $e) {
                $this->logger->error('UPDATE UPLOAD ERROR: ' . $e->getMessage());
                return $this->json(['error' => 'Upload failed: ' . $e->getMessage()], 500);
            }
            
            // Traiter les autres champs depuis FormData
            $categorie->setNom($request->request->get('nom') ?? $categorie->getNom());
            $categorie->setSlug($request->request->get('slug') ?? $categorie->getSlug());
            $categorie->setDescription($request->request->get('description') ?? $categorie->getDescription());
            $status = $request->request->get('status');
            if ($status !== null) {
                $categorie->setStatus($status === 'true' || $status === true);
            }
        } else {
            // JSON ou sans fichier
            $content = $request->getContent();
            error_log('UPDATE REQUEST CONTENT: ' . $content);
            $data = json_decode($content, true);

            if ($data) {
                $categorie->setNom($data['nom'] ?? $categorie->getNom());
                $categorie->setSlug($data['slug'] ?? $categorie->getSlug());
                $categorie->setDescription($data['description'] ?? $categorie->getDescription());
                $categorie->setStatus($data['status'] ?? $categorie->getStatus());
                
                $imageData = $data['image'] ?? null;
                if ($imageData !== null) {
                    if (str_contains($imageData, '/uploads/')) {
                        $parts = explode('/uploads/', $imageData);
                        $imageData = end($parts);
                        if (str_contains($imageData, '/')) {
                            $subParts = explode('/', $imageData);
                            $imageData = end($subParts);
                        }
                    }
                    $categorie->setImage($imageData);
                }
            } else {
                // Fallback: essayer de lire depuis request
                $categorie->setNom($request->request->get('nom') ?? $categorie->getNom());
                $categorie->setSlug($request->request->get('slug') ?? $categorie->getSlug());
                $categorie->setDescription($request->request->get('description') ?? $categorie->getDescription());
                $status = $request->request->get('status');
                if ($status !== null) {
                    $categorie->setStatus($status === 'true' || $status === true);
                }
            }
        }

        $this->em->flush();

        return $this->json([

            'message' =>
                'Catégorie modifiée avec succès'
        ]);
    }

    // =====================================================
    // DELETE CATEGORY
    // =====================================================

    #[Route('/categories/{id}', methods: ['DELETE'])]
    #[IsGranted('PUBLIC_ACCESS')]

    public function deleteCategory(
        Categorie $categorie
    ): JsonResponse {

        $this->em->remove($categorie);

        $this->em->flush();

        return $this->json([

            'message' =>
                'Catégorie supprimée avec succès'
        ]);
    }
}