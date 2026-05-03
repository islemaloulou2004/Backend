<?php

namespace App\Service;

use App\Entity\Produit;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;

class ProduitService
{
    public function __construct(
        private EntityManagerInterface $em,
        private CategorieRepository $categorieRepository
    ) {}

    // 🔹 CREATE
    public function create($dto): Produit
    {
        if (!$dto->nom || !$dto->prix || !$dto->categorieId) {
            throw new \Exception("Champs obligatoires manquants");
        }

        $categorie = $this->categorieRepository->find($dto->categorieId);

        if (!$categorie) {
            throw new \Exception("Catégorie introuvable");
        }

        $produit = new Produit();

        $produit->setNom($dto->nom);
        $produit->setDescription($dto->description ?? '');
        $produit->setPrix($dto->prix);
        $produit->setStock($dto->stock ?? 0);

        // ✅ NOUVEAUX CHAMPS
        $produit->setType($dto->type ?? 'solaire');
        $produit->setGenre($dto->genre ?? 'mixte');
        $produit->setMarque($dto->marque ?? null);
        $produit->setStatus($dto->status ?? true);

        $produit->setImageUrl($dto->imageUrl ?? null);
        $produit->setTauxPromotion($dto->tauxPromotion ?? null);
        $produit->setCategorie($categorie);

        $this->em->persist($produit);
        $this->em->flush();

        return $produit;
    }

    // 🔹 UPDATE
    public function update(Produit $produit, $dto): Produit
    {
        if ($dto->nom !== null) $produit->setNom($dto->nom);
        if ($dto->description !== null) $produit->setDescription($dto->description);
        if ($dto->prix !== null) $produit->setPrix($dto->prix);
        if ($dto->stock !== null) $produit->setStock($dto->stock);

        // ✅ NOUVEAUX
        if ($dto->type !== null) $produit->setType($dto->type);
        if ($dto->genre !== null) $produit->setGenre($dto->genre);
        if ($dto->marque !== null) $produit->setMarque($dto->marque);
        if ($dto->status !== null) $produit->setStatus($dto->status);

        if ($dto->imageUrl !== null) $produit->setImageUrl($dto->imageUrl);
        if ($dto->tauxPromotion !== null) $produit->setTauxPromotion($dto->tauxPromotion);

        if ($dto->categorieId !== null) {
            $categorie = $this->categorieRepository->find($dto->categorieId);

            if (!$categorie) {
                throw new \Exception("Catégorie introuvable");
            }

            $produit->setCategorie($categorie);
        }

        $this->em->flush();

        return $produit;
    }

    // 🔹 DELETE
    public function delete(Produit $produit): void
    {
        $this->em->remove($produit);
        $this->em->flush();
    }
}