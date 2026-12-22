<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\DataFixtures\UnitTests;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use App\Entity\Product;
use App\Entity\Contact;
use Symfony\Component\PasswordHasher\Hasher\PlaintextPasswordHasher;

/**
 * Fixtures combinées pour les tests qui nécessitent plusieurs types d'entités
 */
class AppTestFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Utilisateurs
        $this->loadUsers($manager);
        
        // Produits
        $this->loadProducts($manager);
        
        // Contacts
        $this->loadContacts($manager);

        $manager->flush();
    }

    private function loadUsers(ObjectManager $manager): void
    {
        $hasher = new PlaintextPasswordHasher();

        // Utilisateur standard
        $user = new User();
        $user->setUsername('testuser');
        $user->setRoles(['ROLE_USER']);
        $user->setPassword($hasher->hash('password'));
        $user->setProfiles(['Profil1']);
        $user->setDomains(['Domaine1']);
        $manager->persist($user);
        $this->addReference('app-user-testuser', $user);

        // Utilisateur admin
        $admin = new User();
        $admin->setUsername('adminuser');
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_USER']);
        $admin->setPassword($hasher->hash('adminpassword'));
        $admin->setProfiles(['Profil1', 'Profil2']);
        $admin->setDomains(['Domaine1', 'Domaine2']);
        $manager->persist($admin);
        $this->addReference('app-user-adminuser', $admin);

        // Utilisateur avec seulement ROLE_USER
        $simpleUser = new User();
        $simpleUser->setUsername('simpleuser');
        $simpleUser->setRoles(['ROLE_USER']);
        $simpleUser->setPassword($hasher->hash('simplepassword'));
        $manager->persist($simpleUser);
        $this->addReference('app-user-simpleuser', $simpleUser);
    }

    private function loadProducts(ObjectManager $manager): void
    {
        // Produit 1 - Valide, avec ranking élevé
        $product1 = new Product();
        $product1->setProductName('Produit Valide 1');
        $product1->setProductDescription('Description du produit valide 1');
        $product1->setProductScreenURL(['https://example.com/product1.jpg']);
        $product1->setProductInstructions('Instructions produit 1');
        $product1->setProductTermsofuse('Conditions produit 1');
        $product1->setDomaine('Ressources Humaines');
        $product1->setNature('Jeu de données');
        $product1->setValide(true);
        $product1->setRanking(5.0);
        $product1->setUrl('https://example.com/product1');
        $product1->setTags(['tag1', 'tag2']);
        $product1->setConcepts(['concept1', 'concept2']);
        $manager->persist($product1);
        $this->addReference('app-product-valid-1', $product1);

        // Produit 2 - Valide, ranking moyen
        $product2 = new Product();
        $product2->setProductName('Produit Valide 2');
        $product2->setProductDescription('Description du produit valide 2');
        $product2->setProductScreenURL(['https://example.com/product2.jpg']);
        $product2->setProductInstructions('Instructions produit 2');
        $product2->setProductTermsofuse('Conditions produit 2');
        $product2->setDomaine('Comptabilité-Finances');
        $product2->setNature('Modèle/Agent IA');
        $product2->setValide(true);
        $product2->setRanking(3.0);
        $product2->setUrl('https://example.com/product2');
        $product2->setTags(['tag3']);
        $product2->setConcepts(['concept3']);
        $manager->persist($product2);
        $this->addReference('app-product-valid-2', $product2);

        // Produit 3 - Non valide
        $product3 = new Product();
        $product3->setProductName('Produit Non Valide');
        $product3->setProductDescription('Description du produit non valide');
        $product3->setProductScreenURL([]);
        $product3->setProductInstructions('Instructions produit 3');
        $product3->setProductTermsofuse('Conditions produit 3');
        $product3->setDomaine('Système d\'informations');
        $product3->setNature('Jeu de données');
        $product3->setValide(false);
        $product3->setRanking(1.0);
        $product3->setUrl(null);
        $product3->setTags([]);
        $product3->setConcepts([]);
        $manager->persist($product3);
        $this->addReference('app-product-invalid', $product3);

        // Produit 4 - Avec URL (libre service)
        $product4 = new Product();
        $product4->setProductName('Produit Libre Service');
        $product4->setProductDescription('Description du produit libre service');
        $product4->setProductScreenURL([]);
        $product4->setProductInstructions('Instructions produit 4');
        $product4->setProductTermsofuse('Conditions produit 4');
        $product4->setDomaine('Logistique');
        $product4->setNature('Modèle/Agent IA');
        $product4->setValide(true);
        $product4->setRanking(4.0);
        $product4->setUrl('https://example.com/free-service');
        $product4->setTags(['free', 'service']);
        $product4->setConcepts(['service']);
        $manager->persist($product4);
        $this->addReference('app-product-libre-service', $product4);

        // Produit 5 - Sans URL
        $product5 = new Product();
        $product5->setProductName('Produit Sans URL');
        $product5->setProductDescription('Description du produit sans URL');
        $product5->setProductScreenURL([]);
        $product5->setProductInstructions('Instructions produit 5');
        $product5->setProductTermsofuse('Conditions produit 5');
        $product5->setDomaine('Ressources Humaines');
        $product5->setNature('Jeu de données');
        $product5->setValide(true);
        $product5->setRanking(2.0);
        $product5->setUrl('');
        $product5->setTags(['no-url']);
        $product5->setConcepts([]);
        $manager->persist($product5);
        $this->addReference('app-product-no-url', $product5);
    }

    private function loadContacts(ObjectManager $manager): void
    {
        // Contact valide
        $contact1 = new Contact();
        $contact1->setEmailContact('test@example.com');
        $contact1->setConsent(true);
        $manager->persist($contact1);
        $this->addReference('app-contact-valid', $contact1);

        // Contact sans consentement
        $contact2 = new Contact();
        $contact2->setEmailContact('no-consent@example.com');
        $contact2->setConsent(false);
        $manager->persist($contact2);
        $this->addReference('app-contact-no-consent', $contact2);
    }
}
