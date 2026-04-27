<?php

namespace App\Service;

use App\Entity\Categorie;
use Doctrine\ORM\EntityManagerInterface;

class CategorieService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    public function create($dto): Categorie
    {
        if (empty($dto->nom)) {
            throw new \Exception("Nom obligatoire");
        }

        $cat = new Categorie();
        $cat->setNom($dto->nom);

        if (!empty($dto->description)) {
            $cat->setdescription($dto->description);
        }

        $this->em->persist($cat);
        $this->em->flush();

        return $cat;
    }
}