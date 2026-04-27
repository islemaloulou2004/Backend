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

    // 🔥 LISTE
    #[Route('', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $produits = $this->produitRepository->findAll();

        $data = [];

        foreach ($produits as $p) {
            $data[] = [
                'id' => $p->getId(),
                'nom' => $p->getNom(),
                'prix' => $p->getPrix(),
                'stock' => $p->getStock(),
                'categorie' => $p->getCategorie()?->getId()
            ];
        }

        return new JsonResponse($data);
    }

    // 🔥 SHOW
    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $produit = $this->produitRepository->find($id);

        if (!$produit) {
            return new JsonResponse(['erreur' => 'Produit introuvable'], 404);
        }

        return new JsonResponse([
            'id' => $produit->getId(),
            'nom' => $produit->getNom(),
            'prix' => $produit->getPrix(),
            'stock' => $produit->getStock(),
            'categorie' => $produit->getCategorie()?->getId()
        ]);
    }

    // 🔥 CREATE
    #[Route('', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['nom'], $data['prix'], $data['categorie'])) {
            return new JsonResponse(['erreur' => 'Champs obligatoires manquants'], 400);
        }

        $categorie = $this->categorieRepository->find($data['categorie']);

        if (!$categorie) {
            return new JsonResponse(['erreur' => 'Categorie introuvable'], 404);
        }

        $produit = new Produit();
        $produit->setNom($data['nom']);
        $produit->setPrix($data['prix']);
        $produit->setStock($data['stock'] ?? 0);
        $produit->setDescription($data['description'] ?? null);
        $produit->setTypeProduit($data['typeProduit'] ?? 'simple');
        $produit->setCategorie($categorie);

        $this->em->persist($produit);
        $this->em->flush();

        return new JsonResponse([
            'message' => 'Produit créé',
            'id' => $produit->getId()
        ], 201);
    }

    // 🔥 UPDATE
    #[Route('/{id}', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $produit = $this->produitRepository->find($id);

        if (!$produit) {
            return new JsonResponse(['erreur' => 'Produit introuvable'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['nom'])) $produit->setNom($data['nom']);
        if (isset($data['prix'])) $produit->setPrix($data['prix']);
        if (isset($data['stock'])) $produit->setStock($data['stock']);

        $this->em->flush();

        return new JsonResponse(['message' => 'Produit modifié']);
    }

    // 🔥 DELETE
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
}