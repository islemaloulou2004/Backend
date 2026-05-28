<?php

namespace App\Service;

use App\Entity\Categorie;
use Doctrine\ORM\EntityManagerInterface;

class CategorieService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function create(object $dto): Categorie
    {
        // ✅ Validation propre
        if (empty($dto->nom)) {
            throw new \InvalidArgumentException("Nom obligatoire");
        }

        $cat = new Categorie();
        $cat->setNom(trim($dto->nom));

        // ✅ Correction nom méthode (camelCase)
        if (!empty($dto->description)) {
            $cat->setDescription(trim($dto->description));
        }

        $this->em->persist($cat);
        $this->em->flush();

        return $cat;
    }
}