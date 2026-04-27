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
        if (!$dto->nom || !$dto->prix || !$dto->categorie) {
            throw new \Exception("Champs obligatoires manquants");
        }

        $categorie = $this->categorieRepository->find($dto->categorie);

        if (!$categorie) {
            throw new \Exception("Catégorie introuvable");
        }

        $produit = new Produit();
        $produit->setNom($dto->nom);
        $produit->setDescription($dto->description);
        $produit->setPrix($dto->prix);
        $produit->setStock($dto->stock ?? 0);
        $produit->setTypeProduit($dto->typeProduit ?? 'non défini');
        $produit->setImageUrl($dto->imageUrl);
        $produit->setTauxPromotion($dto->tauxPromotion);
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
        if ($dto->typeProduit !== null) $produit->setTypeProduit($dto->typeProduit);
        if ($dto->imageUrl !== null) $produit->setImageUrl($dto->imageUrl);
        if ($dto->tauxPromotion !== null) $produit->setTauxPromotion($dto->tauxPromotion);

        if ($dto->categorie !== null) {
            $categorie = $this->categorieRepository->find($dto->categorie);

            if (!$categorie) {
                throw new \Exception("Catégorie introuvable");
            }

            $produit->setCategorie($categorie);
        }

        $this->em->flush();

        return $produit;
    }

    // 🔹 DELETE (👉 c’est ça que tu voulais)
    public function delete(Produit $produit): void
    {
        $this->em->remove($produit);
        $this->em->flush();
    }
}