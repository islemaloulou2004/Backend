<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Produit;
use App\Entity\Client;
use App\Entity\Commande;
use App\Entity\Paiement;
use App\Entity\Livraison;
use App\Entity\Notification;
use App\Entity\Prescription;
use App\Entity\SocieteLivraison;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(
        UserPasswordHasherInterface $hasher
    ) {
        $this->hasher = $hasher;
    }

    public function load(
        ObjectManager $manager
    ): void {

        // =====================================================
        // CLIENTS
        // =====================================================

        $client1 = new Client();

        $client1
            ->setNom('Ahmed')
            ->setPrenom('Ben Ali')
            ->setEmail('client1@test.com')
            ->setTelephone('22222222')
            ->setVille('Tunis')
            ->setAdresse('Rue Habib Bourguiba')
            ->setCodePostal('1001')
            ->setPays('Tunisie')
            ->setDateNaissance(
                new \DateTimeImmutable('1998-05-12')
            )
            ->setIsActive(true);

        $client1->setPassword(
            $this->hasher->hashPassword(
                $client1,
                'client123'
            )
        );

        $manager->persist($client1);

        // =====================================================

        $client2 = new Client();

        $client2
            ->setNom('John')
            ->setPrenom('Customer')
            ->setEmail('john.customer@example.com')
            ->setTelephone('33333333')
            ->setVille('Sfax')
            ->setAdresse('Route de Tunis')
            ->setCodePostal('3000')
            ->setPays('Tunisie')
            ->setDateNaissance(
                new \DateTimeImmutable('1995-10-20')
            )
            ->setIsActive(true);

        $client2->setPassword(
            $this->hasher->hashPassword(
                $client2,
                '123456789'
            )
        );

        $manager->persist($client2);

        // =====================================================

        $client3 = new Client();

        $client3
            ->setNom('Sarra')
            ->setPrenom('Trabelsi')
            ->setEmail('sarra@test.com')
            ->setTelephone('44444444')
            ->setVille('Sousse')
            ->setAdresse('Avenue de la Corniche')
            ->setCodePostal('4000')
            ->setPays('Tunisie')
            ->setDateNaissance(
                new \DateTimeImmutable('2000-08-15')
            )
            ->setIsActive(true);

        $client3->setPassword(
            $this->hasher->hashPassword(
                $client3,
                'password123'
            )
        );

        $manager->persist($client3);

        // =====================================================
        // CATEGORIES
        // =====================================================

        $categories = [

            [
                'nom' => 'Lunettes Solaires',
                'slug' => 'lunettes-solaires',
                'description' => 'Catégorie lunettes solaires',
                'image' => 'solaire.jpg',
            ],

            [
                'nom' => 'Lunettes Vue',
                'slug' => 'lunettes-vue',
                'description' => 'Catégorie lunettes vue',
                'image' => 'vue.jpg',
            ],

            [
                'nom' => 'Lentilles de Contact',
                'slug' => 'lentilles-contact',
                'description' => 'Catégorie lentilles',
                'image' => 'lentilles.jpg',
            ],

            [
                'nom' => 'Accessoires',
                'slug' => 'accessoires',
                'description' => 'Accessoires optiques',
                'image' => 'accessoires.jpg',
            ],

        ];

        $allCategories = [];

        foreach ($categories as $data) {

            $categorie = new Categorie();

            $categorie
                ->setNom($data['nom'])
                ->setSlug($data['slug'])
                ->setDescription($data['description'])
                ->setImage($data['image'])
                ->setStatus(true);

            $manager->persist($categorie);

            $allCategories[] = $categorie;
        }

        // =====================================================
        // PRODUITS
        // =====================================================

        $produits = [

            [
                'nom' => 'RayBan Classic',
                'slug' => 'rayban-classic',
                'prix' => 500,
                'promo' => 20,
                'marque' => 'RayBan'
            ],

            [
                'nom' => 'Oakley Sport',
                'slug' => 'oakley-sport',
                'prix' => 600,
                'promo' => 10,
                'marque' => 'Oakley'
            ],

            [
                'nom' => 'Gucci Fashion',
                'slug' => 'gucci-fashion',
                'prix' => 900,
                'promo' => 15,
                'marque' => 'Gucci'
            ],

            [
                'nom' => 'Prada Elite',
                'slug' => 'prada-elite',
                'prix' => 1200,
                'promo' => 25,
                'marque' => 'Prada'
            ],

            [
                'nom' => 'Nike Air Vision',
                'slug' => 'nike-air-vision',
                'prix' => 480,
                'promo' => 5,
                'marque' => 'Nike'
            ],

        ];

        foreach ($produits as $index => $data) {

            $produit = new Produit();

            $produit
                ->setNom($data['nom'])
                ->setSlug($data['slug'])
                ->setDescription(
                    'Produit premium ' . $data['nom']
                )
                ->setPrix($data['prix'])
                ->setStock(rand(5, 30))
                ->setImageUrl(
                    $data['slug'] . '.jpg'
                )
                ->setTauxPromotion(
                    $data['promo']
                )
                ->setType(
                    $index % 2 == 0
                        ? 'solaire'
                        : 'vue'
                )
                ->setGenre(
                    $index % 2 == 0
                        ? 'homme'
                        : 'femme'
                )
                ->setCategorie(
                    $allCategories[
                        array_rand($allCategories)
                    ]
                )
                ->setStatus(true)
                ->setMarque(
                    $data['marque']
                );

            $manager->persist($produit);
        }

        // =====================================================
        // COMMANDES
        // =====================================================

        $commande1 = new Commande();

        $commande1
            ->setReference('CMD-001')
            ->setClient($client1)
            ->setStatutCommande('Confirmée')
            ->setMontantTotal('750')
            ->setNote('Commande test');

        $manager->persist($commande1);

        // =====================================================

        $commande2 = new Commande();

        $commande2
            ->setReference('CMD-002')
            ->setClient($client2)
            ->setStatutCommande('En cours')
            ->setMontantTotal('1200')
            ->setNote('Livraison rapide');

        $manager->persist($commande2);

        // =====================================================

        $commande3 = new Commande();

        $commande3
            ->setReference('CMD-003')
            ->setClient($client3)
            ->setStatutCommande('Livrée')
            ->setMontantTotal('950')
            ->setNote('Commande livrée');

        $manager->persist($commande3);

        // =====================================================
        // SOCIETES LIVRAISON
        // =====================================================

        $societe1 = new SocieteLivraison();

        $societe1
            ->setNomSociete('Rapid Post')
            ->setTelephone('55555555')
            ->setSiege('Tunis')
            ->setAdresse('Centre Urbain Nord');

        $manager->persist($societe1);

        // =====================================================

        $societe2 = new SocieteLivraison();

        $societe2
            ->setNomSociete('Aramex')
            ->setTelephone('99999999')
            ->setSiege('Sousse')
            ->setAdresse('Zone Industrielle');

        $manager->persist($societe2);

        // =====================================================
        // LIVRAISONS
        // =====================================================

        $livraison1 = new Livraison();

        $livraison1
            ->setCommande($commande1)
            ->setSocieteLivraison($societe1)
            ->setTypeLivraison('Express');

        $manager->persist($livraison1);

        // =====================================================

        $livraison2 = new Livraison();

        $livraison2
            ->setCommande($commande2)
            ->setSocieteLivraison($societe2)
            ->setTypeLivraison('Standard');

        $manager->persist($livraison2);

        // =====================================================
        // PAIEMENTS
        // =====================================================

        $paiement1 = new Paiement();

        $paiement1
            ->setReference('PAY-001')
            ->setMontant(750)
            ->setModePaiement('Carte Bancaire')
            ->setCommande($commande1);

        $manager->persist($paiement1);

        // =====================================================

        $paiement2 = new Paiement();

        $paiement2
            ->setReference('PAY-002')
            ->setMontant(1200)
            ->setModePaiement('Cash')
            ->setCommande($commande2);

        $manager->persist($paiement2);

        // =====================================================
        // PRESCRIPTION
        // =====================================================

        $prescription = new Prescription();

        $prescription
            ->setClient($client1)
            ->setCommande($commande1)
            ->setFichier('prescription.pdf')
            ->setSphereOD('-1.25')
            ->setCylindreOD('-0.50')
            ->setAxeOD('90')
            ->setSphereOG('-1.00')
            ->setCylindreOG('-0.25')
            ->setAxeOG('80')
            ->setEcartPupillaire('63')
            ->setStatutValidation('validée')
            ->setCommentaire('Prescription validée');

        $manager->persist($prescription);

        // =====================================================
        // NOTIFICATIONS
        // =====================================================

        $notification1 = new Notification();

        $notification1
            ->setUtilisateur($client1)
            ->setTitre('Commande confirmée')
            ->setMessage(
                'Votre commande CMD-001 a été confirmée'
            )
            ->setTypeNotification('commande')
            ->setCanal('app')
            ->setStatut('envoye')
            ->setIsRead(false)
            ->setLien('/mes-commandes')
            ->setRoleCible('CLIENT');

        $manager->persist($notification1);

        // =====================================================

        $notification2 = new Notification();

        $notification2
            ->setUtilisateur($client2)
            ->setTitre('Promotion spéciale')
            ->setMessage(
                'Profitez de 20% de réduction'
            )
            ->setTypeNotification('promotion')
            ->setCanal('app')
            ->setStatut('envoye')
            ->setIsRead(false)
            ->setLien('/promotions')
            ->setRoleCible('CLIENT');

        $manager->persist($notification2);

        // =====================================================

        $notification3 = new Notification();

        $notification3
            ->setUtilisateur(null)
            ->setTitre('Maintenance')
            ->setMessage(
                'Maintenance prévue dimanche'
            )
            ->setTypeNotification('systeme')
            ->setCanal('app')
            ->setStatut('envoye')
            ->setIsRead(false)
            ->setLien('/')
            ->setRoleCible('TOUS');

        $manager->persist($notification3);

        // =====================================================
        // SAVE
        // =====================================================

        $manager->flush();
    }
}