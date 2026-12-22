<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Repository;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Tests pour UserRepository
 * 
 * Couvre :
 * - Méthodes de base (find, findOneBy, findBy, findAll)
 * - Création et suppression d'utilisateurs
 * - Gestion des rôles
 */
class UserRepositoryTest extends KernelTestCase
{
    private $entityManager;
    private $userRepository;

    protected function setUp(): void
    {
        self::bootKernel();
        
        $this->entityManager = self::getContainer()->get('doctrine')->getManager();
        $this->userRepository = $this->entityManager->getRepository(User::class);
        
        // Nettoyer avant chaque test
        $connection = $this->entityManager->getConnection();
        try {
            $connection->executeStatement('DELETE FROM "user"');
        } catch (\Exception $e) {
            // Si la table n'existe pas ou autre erreur, ignorer
        }
    }

    protected function tearDown(): void
    {
        // Nettoyer après chaque test
        $connection = $this->entityManager->getConnection();
        try {
            $connection->executeStatement('DELETE FROM "user"');
        } catch (\Exception $e) {
            // Si la table n'existe pas ou autre erreur, ignorer
        }
        
        parent::tearDown();
    }

    // ========================================================================
    // TESTS DES MÉTHODES DE BASE
    // ========================================================================

    /**
     * Test de la création et de la récupération d'un utilisateur
     */
    public function testCreateAndFindUser(): void
    {
        // Créer un utilisateur
        $user = new User();
        $user->setUsername('test_repo_user_' . uniqid());
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        $id = $user->getId();
        
        // Récupérer l'utilisateur
        $found = $this->userRepository->find($id);
        
        $this->assertNotNull($found);
        $this->assertStringStartsWith('test_repo_user_', $found->getUsername());
        $this->assertEquals(['ROLE_USER'], $found->getRoles());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    /**
     * Test de findOneBy
     */
    public function testFindOneByUsername(): void
    {
        // Créer un utilisateur
        $user = new User();
        $user->setUsername('unique_repo_user');
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_ADMIN']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        // Récupérer par username
        $found = $this->userRepository->findOneBy(['username' => 'unique_repo_user']);
        
        $this->assertNotNull($found);
        $this->assertEquals('unique_repo_user', $found->getUsername());
        $this->assertContains('ROLE_ADMIN', $found->getRoles());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    /**
     * Test de findBy
     */
    public function testFindByRole(): void
    {
        // Créer des utilisateurs avec différents rôles
        $user1 = new User();
        $user1->setUsername('admin_user_1');
        $user1->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user1->setRoles(['ROLE_ADMIN']);
        
        $user2 = new User();
        $user2->setUsername('admin_user_2');
        $user2->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user2->setRoles(['ROLE_ADMIN']);
        
        $user3 = new User();
        $user3->setUsername('normal_user');
        $user3->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user3->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user1);
        $this->entityManager->persist($user2);
        $this->entityManager->persist($user3);
        $this->entityManager->flush();
        
        // Récupérer par rôle
        // Note: findBy ne peut pas rechercher dans un tableau JSON directement
        // Donc on utilise une approche différente
        $allUsers = $this->userRepository->findAll();
        $adminUsers = [];
        foreach ($allUsers as $u) {
            if (in_array('ROLE_ADMIN', $u->getRoles())) {
                $adminUsers[] = $u;
            }
        }
        
        $this->assertCount(2, $adminUsers);
        
        // Nettoyer
        foreach ($adminUsers as $u) {
            $this->entityManager->remove($u);
        }
        $normalUser = $this->userRepository->findOneBy(['username' => 'normal_user']);
        if ($normalUser) {
            $this->entityManager->remove($normalUser);
        }
        $this->entityManager->flush();
    }

    /**
     * Test de findAll
     */
    public function testFindAll(): void
    {
        $results = $this->userRepository->findAll();
        
        $this->assertIsArray($results);
        // Peut être vide ou contenir des utilisateurs existants
    }

    // ========================================================================
    // TESTS DE GESTION DES RÔLES
    // ========================================================================

    /**
     * Test de la récupération des utilisateurs avec ROLE_USER
     */
    public function testUsersWithRoleUser(): void
    {
        // Créer un utilisateur
        $user = new User();
        $user->setUsername('role_user_test');
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        // Récupérer tous les utilisateurs
        $allUsers = $this->userRepository->findAll();
        
        // Filtrer par rôle
        $userUsers = array_filter($allUsers, function($u) {
            return in_array('ROLE_USER', $u->getRoles());
        });
        
        $this->assertNotEmpty($userUsers);
        
        // Nettoyer
        $testUser = $this->userRepository->findOneBy(['username' => 'role_user_test']);
        if ($testUser) {
            $this->entityManager->remove($testUser);
        }
        $this->entityManager->flush();
    }

    // ========================================================================
    // TESTS DE VALIDATION DES DONNÉES
    // ========================================================================

    /**
     * Test de la création d'un utilisateur avec username vide
     */
    public function testUserWithEmptyUsername(): void
    {
        $user = new User();
        $user->setUsername('');
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        $id = $user->getId();
        
        $found = $this->userRepository->find($id);
        $this->assertNotNull($found);
        $this->assertEquals('', $found->getUsername());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    /**
     * Test de la création d'un utilisateur avec un username très long
     */
    public function testUserWithLongUsername(): void
    {
        $longUsername = str_repeat('a', 180); // Longueur maximale
        
        $user = new User();
        $user->setUsername($longUsername);
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        $id = $user->getId();
        
        $found = $this->userRepository->find($id);
        $this->assertNotNull($found);
        $this->assertEquals($longUsername, $found->getUsername());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    // ========================================================================
    // TESTS DE MISE À JOUR
    // ========================================================================

    /**
     * Test de la mise à jour d'un utilisateur
     */
    public function testUpdateUser(): void
    {
        // Créer un utilisateur
        $user = new User();
        $user->setUsername('original_user');
        $user->setPassword(password_hash('original_password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        $id = $user->getId();
        
        // Mettre à jour
        $user->setUsername('updated_user');
        $user->setPassword(password_hash('new_password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_ADMIN']);
        $this->entityManager->flush();
        
        // Vérifier la mise à jour
        $found = $this->userRepository->find($id);
        $this->assertNotNull($found);
        $this->assertEquals('updated_user', $found->getUsername());
        $this->assertContains('ROLE_ADMIN', $found->getRoles());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    // ========================================================================
    // TESTS DE SUPPRESSION
    // ========================================================================

    /**
     * Test de la suppression d'un utilisateur
     */
    public function testDeleteUser(): void
    {
        // Créer un utilisateur
        $user = new User();
        $user->setUsername('to_delete_user');
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        $id = $user->getId();
        
        // Supprimer
        $this->entityManager->remove($user);
        $this->entityManager->flush();
        
        // Vérifier la suppression
        $found = $this->userRepository->find($id);
        $this->assertNull($found);
    }

    // ========================================================================
    // TESTS DE RECHERCHE AVEC CRITÈRES
    // ========================================================================

    /**
     * Test de la recherche avec plusieurs critères
     */
    public function testFindByMultipleCriteria(): void
    {
        // Créer un utilisateur
        $user = new User();
        $user->setUsername('criteria_user');
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        // Rechercher
        $results = $this->userRepository->findBy([
            'username' => 'criteria_user',
        ]);
        
        $this->assertNotEmpty($results);
        $this->assertCount(1, $results);
        
        // Nettoyer
        foreach ($results as $u) {
            $this->entityManager->remove($u);
        }
        $this->entityManager->flush();
    }
}
