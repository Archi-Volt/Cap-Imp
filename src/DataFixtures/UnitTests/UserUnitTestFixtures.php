<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\DataFixtures\UnitTests;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\PlaintextPasswordHasher;

class UserUnitTestFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Créer un utilisateur standard
        $user = new User();
        $user->setUsername('testuser');
        $user->setRoles(['ROLE_USER']);
        $hasher = new PlaintextPasswordHasher();
        $user->setPassword($hasher->hash('password'));
        $manager->persist($user);
        $this->addReference('user-testuser', $user);

        // Créer un utilisateur admin
        $admin = new User();
        $admin->setUsername('adminuser');
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_USER']);
        $admin->setPassword($hasher->hash('adminpassword'));
        $manager->persist($admin);
        $this->addReference('user-adminuser', $admin);

        // Créer un utilisateur avec profils et domaines
        $userWithProfiles = new User();
        $userWithProfiles->setUsername('user_with_profiles');
        $userWithProfiles->setRoles(['ROLE_USER']);
        $userWithProfiles->setPassword($hasher->hash('password'));
        $userWithProfiles->setProfiles(['Profil1', 'Profil2']);
        $userWithProfiles->setDomains(['Domaine1', 'Domaine2']);
        $manager->persist($userWithProfiles);
        $this->addReference('user-with-profiles', $userWithProfiles);

        $manager->flush();
    }
}
