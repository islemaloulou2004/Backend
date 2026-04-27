<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Produit;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 🔥 CATEGORIES
        $optique = new Categorie();
        $optique->setNom('Lunettes optiques');
        $optique->setDescription('Lunettes de vue');
        $manager->persist($optique);

        $solaire = new Categorie();
        $solaire->setNom('Lunettes solaires');
        $solaire->setDescription('Lunettes de soleil');
        $manager->persist($solaire);

        // 🔥 PRODUITS OPTIQUES
        $p1 = new Produit();
        $p1->setNom('Monture Classique Noire');
        $p1->setDescription('Monture élégante pour usage quotidien');
        $p1->setPrix(120);
        $p1->setStock(50);
        $p1->setTypeProduit('optique');
        $p1->setCategorie($optique);
        $p1->setImageUrl('https://example.com/lunette1.jpg');
        $p1->setTauxPromotion(0);
        $manager->persist($p1);

        $p2 = new Produit();
        $p2->setNom('Monture Carrée Moderne');
        $p2->setDescription('Design moderne et léger');
        $p2->setPrix(150);
        $p2->setStock(30);
        $p2->setTypeProduit('optique');
        $p2->setCategorie($optique);
        $p2->setImageUrl('https://example.com/lunette2.jpg');
        $p2->setTauxPromotion(10);
        $manager->persist($p2);

        // 🔥 PRODUITS SOLAIRES
        $p3 = new Produit();
        $p3->setNom('RayBan Aviator');
        $p3->setDescription('Protection UV avec style');
        $p3->setPrix(200);
        $p3->setStock(20);
        $p3->setTypeProduit('solaire');
        $p3->setCategorie($solaire);
        $p3->setImageUrl('https://example.com/lunette3.jpg');
        $p3->setTauxPromotion(15);
        $manager->persist($p3);

        $p4 = new Produit();
        $p4->setNom('Lunette Soleil Sport');
        $p4->setDescription('Idéale pour sport et extérieur');
        $p4->setPrix(90);
        $p4->setStock(40);
        $p4->setTypeProduit('solaire');
        $p4->setCategorie($solaire);
        $p4->setImageUrl('https://example.com/lunette4.jpg');
        $p4->setTauxPromotion(5);
        $manager->persist($p4);

        $manager->flush();
    }
}