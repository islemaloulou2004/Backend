<?php

namespace App\Controller;

use App\Entity\Produit;
use App\Repository\ProduitRepository;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/produits')]
class ProduitController extends AbstractController
{
    public function __construct(
        private ProduitRepository $produitRepository,
        private CategorieRepository $categorieRepository,
        private EntityManagerInterface $em
    ) {}

    // ✅ LISTE
    #[Route('', methods: ['GET'])]
    public function index(Request $request): JsonResponse
    {
        $produits = $this->produitRepository->findAll();

        $data = [];
        foreach ($produits as $p) {
            $data[] = $this->formatProduit($p);
        }

        return new JsonResponse($data);
    }

    // ✅ SHOW
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $produit = $this->produitRepository->find($id);

        if (!$produit) {
            return new JsonResponse(['erreur' => 'Produit introuvable'], 404);
        }

        return new JsonResponse($this->formatProduit($produit));
    }

    // ✅ CREATE
    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['nom'], $data['prix'], $data['categorieId'])) {
            return new JsonResponse(['erreur' => 'Champs obligatoires manquants'], 400);
        }

        $categorie = $this->categorieRepository->find($data['categorieId']);
        if (!$categorie) {
            return new JsonResponse(['erreur' => 'Catégorie introuvable'], 404);
        }

        $produit = new Produit();
        $produit->setNom($data['nom']);
        $produit->setPrix($data['prix']);
        $produit->setStock($data['stock'] ?? 0);
        $produit->setDescription($data['description'] ?? '');

        // ✅ NOUVEAUX CHAMPS
        $produit->setType($data['type'] ?? 'solaire');
        $produit->setGenre($data['genre'] ?? 'mixte');
        $produit->setMarque($data['marque'] ?? null);
        $produit->setStatus($data['status'] ?? true);

        $produit->setImageUrl($data['imageUrl'] ?? null);
        $produit->setTauxPromotion($data['tauxPromotion'] ?? null);
        $produit->setCategorie($categorie);

        $this->em->persist($produit);
        $this->em->flush();

        return new JsonResponse([
            'message' => 'Produit créé',
            'produit' => $this->formatProduit($produit)
        ], 201);
    }

    // ✅ UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $produit = $this->produitRepository->find($id);

        if (!$produit) {
            return new JsonResponse(['erreur' => 'Produit introuvable'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['nom']))           $produit->setNom($data['nom']);
        if (isset($data['prix']))          $produit->setPrix($data['prix']);
        if (isset($data['stock']))         $produit->setStock($data['stock']);
        if (isset($data['description']))   $produit->setDescription($data['description']);

        // ✅ NOUVEAUX CHAMPS
        if (isset($data['type']))   $produit->setType($data['type']);
        if (isset($data['genre']))  $produit->setGenre($data['genre']);
        if (isset($data['marque'])) $produit->setMarque($data['marque']);
        if (isset($data['status'])) $produit->setStatus($data['status']);

        if (isset($data['imageUrl']))      $produit->setImageUrl($data['imageUrl']);
        if (isset($data['tauxPromotion'])) $produit->setTauxPromotion($data['tauxPromotion']);

        if (isset($data['categorieId'])) {
            $categorie = $this->categorieRepository->find($data['categorieId']);
            if ($categorie) {
                $produit->setCategorie($categorie);
            }
        }

        $this->em->flush();

        return new JsonResponse([
            'message' => 'Produit modifié',
            'produit' => $this->formatProduit($produit)
        ]);
    }

    // ✅ DELETE
    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $produit = $this->produitRepository->find($id);

        if (!$produit) {
            return new JsonResponse(['erreur' => 'Produit introuvable'], 404);
        }

        $this->em->remove($produit);
        $this->em->flush();

        return new JsonResponse(['message' => 'Produit supprimé']);
    }

    // ✅ FORMAT PRODUIT
    private function formatProduit(Produit $p): array
    {
        return [
            'id'            => $p->getId(),
            'nom'           => $p->getNom(),
            'description'   => $p->getDescription(),
            'prix'          => $p->getPrix(),
            'stock'         => $p->getStock(),
            'imageUrl'      => $p->getImageUrl(),
            'tauxPromotion' => $p->getTauxPromotion(),

            // ✅ NOUVEAUX
            'type'          => $p->getType(),
            'genre'         => $p->getGenre(),
            'marque'        => $p->getMarque(),
            'status'        => $p->getStatus(),

            'categorie' => $p->getCategorie() ? [
                'id'  => $p->getCategorie()->getId(),
                'nom' => $p->getCategorie()->getNom(),
            ] : null,
        ];
    }
}