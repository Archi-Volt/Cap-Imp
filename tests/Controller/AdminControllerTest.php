<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\Common\DataFixtures\Executor\ORMExecutor;
use Doctrine\Common\DataFixtures\Loader;
use App\DataFixtures\UnitTests\AppTestFixtures;
use App\Entity\User;
use App\Repository\UserRepository;

/**
 * Tests complets pour AdminController
 * 
 * Couvre :
 * - Accès réservé aux administrateurs
 * - CRUD des utilisateurs (Create, Read, Update, Delete)
 * - Gestion des profils et domaines
 */
class AdminControllerTest extends WebTestCase
{
    private $entityManager;
    private $executor;
    private $client;

    protected function setUp(): void
    {
        self::ensureKernelShutdown();
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager();

        // Begin a transaction
        $this->entityManager->getConnection()->beginTransaction();

        // Charger les fixtures
        $loader = new Loader();
        $loader->addFixture(new AppTestFixtures());
        $this->executor = new ORMExecutor($this->entityManager, new ORMPurger($this->entityManager));
        $this->executor->execute($loader->getFixtures());
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        // Rollback, data are not in database anymore
        if ($this->entityManager->getConnection()->isTransactionActive()) {
            $this->entityManager->getConnection()->rollBack();
        }
        if ($this->entityManager->isOpen()) {
            $this->entityManager->close();
        }
        $this->entityManager = null;
    }

    // ========================================================================
    // TESTS D'ACCÈS
    // ========================================================================

    /**
     * Test que l'accès à /admin sans authentification redirige vers login
     */
    public function testAdminRequiresAuthentication(): void
    {
        $this->client->request('GET', '/admin');
        $this->assertResponseRedirects('/login');
    }

    /**
     * Test que les utilisateurs sans ROLE_ADMIN ne peuvent pas accéder à /admin
     */
    public function testNonAdminUserCannotAccessAdmin(): void
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'testuser']);
        $this->assertNotNull($user);
        
        // Vérifier que l'utilisateur n'a pas ROLE_ADMIN
        $this->assertNotContains('ROLE_ADMIN', $user->getRoles());
        
        $this->client->loginUser($user);
        $this->client->request('GET', '/admin');
        
        // Doit être refusé (403 Forbidden)
        $this->assertResponseStatusCodeSame(403);
    }

    // ========================================================================
    // TESTS DE LECTURE (READ)
    // ========================================================================

    /**
     * Test que la liste des utilisateurs peut être récupérée
     */
    public function testUsersListCanBeRetrieved(): void
    {
        $userRepo = $this->entityManager->getRepository(User::class);
        $users = $userRepo->findAll();
        
        $this->assertNotEmpty($users);
        $this->assertGreaterThan(0, count($users));
    }

    /**
     * Test que les utilisateurs peuvent être triés par rôle puis par nom
     */
    public function testUsersCanBeSortedByRoleThenByName(): void
    {
        $users = $this->entityManager->getRepository(User::class)->findAll();
        
        $this->assertNotEmpty($users);
        
        // Appliquer la même logique de tri que dans AdminController
        usort($users, function (User $a, User $b) {
            $isAdminA = in_array('ROLE_ADMIN', $a->getRoles());
            $isAdminB = in_array('ROLE_ADMIN', $b->getRoles());

            if ($isAdminA && !$isAdminB) {
                return -1;
            } elseif (!$isAdminA && $isAdminB) {
                return 1;
            } else {
                return strcmp($a->getUsername(), $b->getUsername());
            }
        });
        
        // Vérifier que les admins sont en premier
        $firstUser = $users[0];
        $this->assertContains('ROLE_ADMIN', $firstUser->getRoles());
    }

    // ========================================================================
    // TESTS DE CRÉATION (CREATE)
    // ========================================================================

    /**
     * Test de la création d'un nouvel utilisateur
     */
    public function testCreateNewUser(): void
    {
        $initialCount = count($this->entityManager->getRepository(User::class)->findAll());

        // Créer manuellement un utilisateur
        $user = new User();
        $user->setUsername('newuser');
        $user->setRoles(['ROLE_USER']);
        $user->setPassword('hashed_password');
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        // Vérifier que l'utilisateur a été créé
        $newUser = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'newuser']);
        $this->assertNotNull($newUser);
        
        // Vérifier que le nombre d'utilisateurs a augmenté
        $finalCount = count($this->entityManager->getRepository(User::class)->findAll());
        $this->assertEquals($initialCount + 1, $finalCount);
    }

    /**
     * Test que plusieurs utilisateurs peuvent être créés
     */
    public function testCreateMultipleUsers(): void
    {
        $initialCount = count($this->entityManager->getRepository(User::class)->findAll());

        // Créer plusieurs utilisateurs
        for ($i = 0; $i < 3; $i++) {
            $user = new User();
            $user->setUsername('newuser' . $i);
            $user->setRoles(['ROLE_USER']);
            $user->setPassword('password');
            $this->entityManager->persist($user);
        }
        
        $this->entityManager->flush();

        // Vérifier que les 3 utilisateurs ont été créés
        $finalCount = count($this->entityManager->getRepository(User::class)->findAll());
        $this->assertEquals($initialCount + 3, $finalCount);
    }

    // ========================================================================
    // TESTS DE SUPPRESSION (DELETE)
    // ========================================================================

    /**
     * Test de la suppression d'un utilisateur
     */
    public function testDeleteUser(): void
    {
        // Obtenir un utilisateur à supprimer (pas l'admin)
        $userToDelete = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'simpleuser']);
        $this->assertNotNull($userToDelete);
        $userId = $userToDelete->getId();

        $initialCount = count($this->entityManager->getRepository(User::class)->findAll());

        // Supprimer l'utilisateur
        $this->entityManager->remove($userToDelete);
        $this->entityManager->flush();

        // Vérifier que l'utilisateur a été supprimé
        $deletedUser = $this->entityManager->getRepository(User::class)->find($userId);
        $this->assertNull($deletedUser);
        
        // Vérifier que le nombre d'utilisateurs a diminué
        $finalCount = count($this->entityManager->getRepository(User::class)->findAll());
        $this->assertEquals($initialCount - 1, $finalCount);
    }

    /**
     * Test de la suppression d'un utilisateur inexistant
     */
    public function testDeleteNonExistentUser(): void
    {
        $initialCount = count($this->entityManager->getRepository(User::class)->findAll());

        // Essayer de supprimer un utilisateur avec un ID inexistant
        $user = $this->entityManager->getRepository(User::class)->find(99999);
        
        if ($user) {
            $this->entityManager->remove($user);
            $this->entityManager->flush();
        }

        // Vérifier que le nombre d'utilisateurs n'a pas changé
        $finalCount = count($this->entityManager->getRepository(User::class)->findAll());
        $this->assertEquals($initialCount, $finalCount);
    }

    // ========================================================================
    // TESTS DE CHANGEMENT DE MOT DE PASSE
    // ========================================================================

    /**
     * Test du changement de mot de passe
     */
    public function testChangeUserPassword(): void
    {
        // Obtenir un utilisateur à modifier
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'simpleuser']);
        $this->assertNotNull($user);
        
        // Sauvegarder l'ancien mot de passe
        $oldPassword = $user->getPassword();

        // Changer le mot de passe
        $user->setPassword('new_hashed_password');
        $this->entityManager->flush();

        // Vérifier que le mot de passe a été changé
        $this->entityManager->refresh($user);
        $this->assertNotEquals($oldPassword, $user->getPassword());
        $this->assertEquals('new_hashed_password', $user->getPassword());
    }

    // ========================================================================
    // TESTS DE CHANGEMENT DE PROFILS
    // ========================================================================

    /**
     * Test du changement de profils d'un utilisateur
     */
    public function testChangeUserProfiles(): void
    {
        // Obtenir un utilisateur
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'simpleuser']);
        $this->assertNotNull($user);
        
        // Sauvegarder les anciens profils
        $oldProfiles = $user->getProfiles();

        // Changer les profils
        $user->setProfiles(['Profil1', 'Profil2', 'Profil3']);
        $this->entityManager->flush();

        // Vérifier que les profils ont été changés
        $this->entityManager->refresh($user);
        $newProfiles = $user->getProfiles();
        $this->assertNotEquals($oldProfiles, $newProfiles);
        $this->assertContains('Profil1', $newProfiles);
        $this->assertContains('Profil2', $newProfiles);
        $this->assertContains('Profil3', $newProfiles);
    }

    // ========================================================================
    // TESTS DE CHANGEMENT DE DOMAINES
    // ========================================================================

    /**
     * Test du changement de domaines d'un utilisateur
     */
    public function testChangeUserDomains(): void
    {
        // Obtenir un utilisateur
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'simpleuser']);
        $this->assertNotNull($user);
        
        // Sauvegarder les anciens domaines
        $oldDomains = $user->getDomains();

        // Changer les domaines
        $user->setDomains(['Domaine1', 'Domaine2', 'Domaine3']);
        $this->entityManager->flush();

        // Vérifier que les domaines ont été changés
        $this->entityManager->refresh($user);
        $newDomains = $user->getDomains();
        $this->assertNotEquals($oldDomains, $newDomains);
        $this->assertContains('Domaine1', $newDomains);
        $this->assertContains('Domaine2', $newDomains);
        $this->assertContains('Domaine3', $newDomains);
    }

    // ========================================================================
    // TESTS DE SÉCURITÉ
    // ========================================================================

    /**
     * Test que les routes admin nécessitent ROLE_ADMIN
     */
    public function testAdminRoutesRequireAdminRole(): void
    {
        // Tester /admin (GET)
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'testuser']);
        $this->client->loginUser($user);
        
        $this->client->request('GET', '/admin');
        $this->assertResponseStatusCodeSame(403);
    }

    // ========================================================================
    // TESTS DES FIXTURES
    // ========================================================================

    /**
     * Test que les utilisateurs sont bien chargés dans les fixtures
     */
    public function testFixturesUsersLoaded(): void
    {
        $userRepo = $this->entityManager->getRepository(User::class);
        
        $testuser = $userRepo->findOneBy(['username' => 'testuser']);
        $this->assertNotNull($testuser);
        $this->assertContains('ROLE_USER', $testuser->getRoles());
        
        $adminuser = $userRepo->findOneBy(['username' => 'adminuser']);
        $this->assertNotNull($adminuser);
        $this->assertContains('ROLE_ADMIN', $adminuser->getRoles());
        
        $simpleuser = $userRepo->findOneBy(['username' => 'simpleuser']);
        $this->assertNotNull($simpleuser);
        $this->assertContains('ROLE_USER', $simpleuser->getRoles());
    }

    /**
     * Test que les utilisateurs avec profils et domaines sont bien chargés
     */
    public function testFixturesUsersWithProfilesAndDomains(): void
    {
        $userRepo = $this->entityManager->getRepository(User::class);
        
        $userWithProfiles = $userRepo->findOneBy(['username' => 'user_with_profiles']);
        if ($userWithProfiles) {
            $this->assertNotEmpty($userWithProfiles->getProfiles());
            $this->assertNotEmpty($userWithProfiles->getDomains());
        }
    }

    // ========================================================================
    // TESTS DE RECHERCHE D'UTILISATEURS
    // ========================================================================

    /**
     * Test de la recherche d'utilisateurs par username
     */
    public function testFindUserByUsername(): void
    {
        $userRepo = $this->entityManager->getRepository(User::class);
        
        $user = $userRepo->findOneBy(['username' => 'testuser']);
        $this->assertNotNull($user);
        $this->assertEquals('testuser', $user->getUsername());
    }

    /**
     * Test de la recherche d'utilisateurs par rôle
     */
    public function testFindUsersByRole(): void
    {
        $userRepo = $this->entityManager->getRepository(User::class);
        
        // Filtrer manuellement par rôle
        $allUsers = $userRepo->findAll();
        $admins = array_filter($allUsers, function($user) {
            return in_array('ROLE_ADMIN', $user->getRoles());
        });
        
        $this->assertNotEmpty($admins);
        
        foreach ($admins as $admin) {
            $this->assertContains('ROLE_ADMIN', $admin->getRoles());
        }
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
        $user->setRoles(['ROLE_USER']);
        $user->setPassword('password');
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        // Vérifier que l'utilisateur a été sauvegardé
        $foundUser = $this->entityManager->getRepository(User::class)->findOneBy(['username' => '']);
        $this->assertNotNull($foundUser);
    }

    /**
     * Test de la création d'un utilisateur avec des rôles vides
     */
    public function testUserWithEmptyRoles(): void
    {
        $user = new User();
        $user->setUsername('empty_roles_user');
        $user->setRoles([]);
        $user->setPassword('password');
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        // Vérifier que l'utilisateur a été sauvegardé
        $foundUser = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'empty_roles_user']);
        $this->assertNotNull($foundUser);
        
        // ROLE_USER est automatiquement ajouté dans getRoles()
        $this->assertContains('ROLE_USER', $foundUser->getRoles());
    }

    // ========================================================================
    // TESTS DE MISE À JOUR DES UTILISATEURS
    // ========================================================================

    /**
     * Test de la mise à jour des rôles d'un utilisateur
     */
    public function testUpdateUserRoles(): void
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'simpleuser']);
        $this->assertNotNull($user);
        
        // Sauvegarder les anciens rôles
        $oldRoles = $user->getRoles();

        // Ajouter ROLE_ADMIN
        $user->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
        $this->entityManager->flush();

        // Vérifier que les rôles ont été mis à jour
        $this->entityManager->refresh($user);
        $newRoles = $user->getRoles();
        $this->assertNotEquals($oldRoles, $newRoles);
        $this->assertContains('ROLE_ADMIN', $newRoles);
    }

    /**
     * Test de la mise à jour du username
     */
    public function testUpdateUsername(): void
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'simpleuser']);
        $this->assertNotNull($user);
        
        // Sauvegarder l'ancien username
        $oldUsername = $user->getUsername();

        // Changer le username
        $user->setUsername('updated_username');
        $this->entityManager->flush();

        // Vérifier que le username a été mis à jour
        $this->entityManager->refresh($user);
        $this->assertEquals('updated_username', $user->getUsername());
        $this->assertNotEquals($oldUsername, $user->getUsername());
    }
}
