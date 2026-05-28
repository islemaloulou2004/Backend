<?php

namespace App\DataFixtures;

use App\Entity\Administrateur;

use Doctrine\Bundle\FixturesBundle\Fixture;

use Doctrine\Persistence\ObjectManager;

use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdminFixtures extends Fixture
{
    private UserPasswordHasherInterface
        $hasher;

    public function __construct(
        UserPasswordHasherInterface
        $hasher
    )
    {
        $this->hasher = $hasher;
    }

    public function load(
        ObjectManager $manager
    ): void
    {

        $admin =
            new Administrateur();

        // =====================
        // INFOS
        // =====================

        $admin->setNom(
            'Admin'
        );

        $admin->setPrenom(
            'Super'
        );

        $admin->setEmail(
            'admin@admin.com'
        );

        $admin->setTelephone(
            '11111111'
        );

        $admin->setIsActive(true);

        // =====================
        // PASSWORD
        // =====================

        $password =

            $this->hasher
                ->hashPassword(

                    $admin,

                    'admin123'
                );

        $admin->setPassword(
            $password
        );

        // =====================
        // SAVE
        // =====================

        $manager->persist(
            $admin
        );

        $manager->flush();
    }
}