<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Utilisateur;
use App\Entity\Categorie;
use App\Entity\Produit;
use App\Entity\Commande;
use App\Entity\LigneCommande;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        // ========================
        // 🔐 UTILISATEUR
        // ========================
        $user = new Utilisateur();
        $user->setEmail('user@test.com');
        $user->setNom('Test');
        $user->setRoles(['ROLE_USER']);

        $password = $this->hasher->hashPassword($user, 'user123');
        $user->setPassword($password);

        $manager->persist($user);

        // ========================
        // 👤 CLIENT (profil)
        // ========================
        $client = new Client();
        $client->setNom('Test');
        $client->setPrenom('User');
        $client->setUtilisateur($user); // 🔗 relation

        $manager->persist($client);

        // ========================
        // 🏷️ CATEGORIES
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
        // 👓 PRODUITS
        // ========================
        $p1 = new Produit();
        $p1->setNom('Monture Classique');
        $p1->setDescription('Monture élégante');
        $p1->setPrix(120);
        $p1->setStock(50);
        $p1->setTypeProduit('optique');
        $p1->setCategorie($optique);
        $manager->persist($p1);

        $p2 = new Produit();
        $p2->setNom('RayBan Aviator');
        $p2->setDescription('Lunettes de soleil stylées');
        $p2->setPrix(200);
        $p2->setStock(20);
        $p2->setTypeProduit('solaire');
        $p2->setCategorie($solaire);
        $manager->persist($p2);

        // ========================
        // 🧾 COMMANDE
        // ========================
        $commande = new Commande();
        $commande->setClient($client);
        $commande->setStatutCommande('en_cours');
        $commande->setTypeCommande('standard');

        $manager->persist($commande);

        // ========================
        // 📦 LIGNE COMMANDE
        // ========================
        $ligne = new LigneCommande();
        $ligne->setCommande($commande);
        $ligne->setProduit($p1);
        $ligne->setQuantite(2);
        $ligne->setPrix(120);

        $manager->persist($ligne);

        // ========================
        // 💰 TOTAL
        // ========================
        $commande->calculerTotal();

        // ========================
        // 💾 SAVE
        // ========================
        $manager->flush();
    }
}