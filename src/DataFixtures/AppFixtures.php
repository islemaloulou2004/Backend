<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Categorie;
use App\Entity\Produit;
use App\Entity\Commande;
use App\Entity\LigneCommande;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        // ========================
        // 🔥 CLIENT
        // ========================
        $client = new Client();
        $client->setEmail('aaa@aaa.com');
        $client->setNom('Test');
        $client->setPrenom('User');

        $hashedPassword = $this->hasher->hashPassword($client, 'aaa123');
        $client->setPassword($hashedPassword);

        $client->setRoles(['ROLE_USER']); // ✅ correction

        $manager->persist($client);

        // ========================
        // 🔥 CATEGORIES
        // ========================
        $optique = new Categorie();
        $optique->setNom('Lunettes optiques');
        $optique->setDescription('Lunettes de vue');
        $manager->persist($optique);

        $solaire = new Categorie();
        $solaire->setNom('Lunettes solaires');
        $solaire->setDescription('Lunettes de soleil');
        $manager->persist($solaire);

        // ========================
        // 🔥 PRODUITS
        // ========================
        $p1 = new Produit();
        $p1->setNom('Monture Classique');
        $p1->setDescription('Monture élégante');
        $p1->setPrix(120);
        $p1->setStock(50);
        $p1->setTypeProduit('optique');
        $p1->setCategorie($optique);
        $p1->setImageUrl('https://example.com/1.jpg');
        $p1->setTauxPromotion(0);
        $manager->persist($p1);

        $p2 = new Produit();
        $p2->setNom('RayBan Aviator');
        $p2->setDescription('Lunettes solaires');
        $p2->setPrix(200);
        $p2->setStock(20);
        $p2->setTypeProduit('solaire');
        $p2->setCategorie($solaire);
        $p2->setImageUrl('https://example.com/2.jpg');
        $p2->setTauxPromotion(10);
        $manager->persist($p2);

        // ========================
        // 🔥 COMMANDE
        // ========================
        $commande = new Commande();

        // ⚠️ PAS setDate() → déjà auto dans __construct
        // $commande->setDateCommande(new \DateTime()); ❌ inutile

        $commande->setStatutCommande('en_cours');
        $commande->setTypeCommande('standard');

        // ✔ CORRECTION ICI
        $commande->setClient($client);

        $manager->persist($commande);

        // ========================
        // 🔥 LIGNE COMMANDE
        // ========================
        $ligne = new LigneCommande();
        $ligne->setProduit($p1);
        $ligne->setQuantite(2);
        $ligne->setPrix(120);
        $ligne->setCommande($commande);

        $manager->persist($ligne);

        // ========================
        // 🔥 CALCUL TOTAL
        // ========================
        $commande->calculerTotal();

        // ========================
        // 🔥 SAVE
        // ========================
        $manager->flush();
    }
}