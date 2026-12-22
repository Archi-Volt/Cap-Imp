<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Entity;

use App\Entity\User;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires pour l'entité User
 * 
 * Couvre :
 * - Getters et setters
 * - Méthodes d'UserInterface
 * - Validation des données
 */
class UserTest extends TestCase
{
    // ========================================================================
    // TESTS DES PROPRIÉTÉS DE BASE
    // ========================================================================

    /**
     * Test du getter et setter pour id
     */
    public function testId(): void
    {
        $user = new User();
        
        $this->assertNull($user->getId());
        
        // L'ID est en lecture seule (géré par Doctrine)
    }

    /**
     * Test du getter et setter pour username
     */
    public function testUsername(): void
    {
        $user = new User();
        
        $user->setUsername('test_user');
        $this->assertEquals('test_user', $user->getUsername());
    }

    /**
     * Test du getter et setter pour password
     */
    public function testPassword(): void
    {
        $user = new User();
        
        $user->setPassword('hashed_password');
        $this->assertEquals('hashed_password', $user->getPassword());
    }

    /**
     * Test du getter et setter pour roles
     */
    public function testRoles(): void
    {
        $user = new User();
        
        $user->setRoles(['ROLE_USER']);
        $this->assertEquals(['ROLE_USER'], $user->getRoles());

        $user->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
        $this->assertEquals(['ROLE_USER', 'ROLE_ADMIN'], $user->getRoles());
    }

    // ========================================================================
    // TESTS DES MÉTHODES D'UserInterface
    // ========================================================================

    /**
     * Test de getUserIdentifier()
     */
    public function testGetUserIdentifier(): void
    {
        $user = new User();
        $user->setUsername('test_user');
        
        $this->assertEquals('test_user', $user->getUserIdentifier());
    }

    /**
     * Test de getRoles() avec rôle par défaut
     */
    public function testGetRolesWithDefault(): void
    {
        $user = new User();
        $user->setRoles([]);
        
        // La méthode getRoles() dans l'entité ajoute automatiquement ROLE_USER
        $roles = $user->getRoles();
        $this->assertContains('ROLE_USER', $roles);
    }

    /**
     * Test de getRoles() avec des rôles personnalisés
     */
    public function testGetRolesWithCustomRoles(): void
    {
        $user = new User();
        $user->setRoles(['ROLE_ADMIN']);
        
        $roles = $user->getRoles();
        $this->assertContains('ROLE_ADMIN', $roles);
        $this->assertContains('ROLE_USER', $roles);
    }

    // ========================================================================
    // TESTS DES MÉTHODES SPÉCIFIQUES
    // ========================================================================

    /**
     * Test du getter et setter pour profiles
     */
    public function testProfiles(): void
    {
        $user = new User();
        
        $user->setProfiles(['Profil1', 'Profil2']);
        $this->assertEquals(['Profil1', 'Profil2'], $user->getProfiles());

        $user->setProfiles(null);
        $this->assertNull($user->getProfiles());
    }

    /**
     * Test du getter et setter pour domains
     */
    public function testDomains(): void
    {
        $user = new User();
        
        $user->setDomains(['Domaine1', 'Domaine2']);
        $this->assertEquals(['Domaine1', 'Domaine2'], $user->getDomains());

        $user->setDomains(null);
        $this->assertNull($user->getDomains());
    }

    // ========================================================================
    // TESTS DE VALIDATION DES DONNÉES
    // ========================================================================

    /**
     * Test de la création d'un utilisateur avec des valeurs valides
     */
    public function testUserWithValidData(): void
    {
        $user = new User();
        $user->setUsername('valid_user');
        $user->setPassword('hashed_password');
        $user->setRoles(['ROLE_USER']);
        $user->setProfiles(['Profil1']);
        $user->setDomains(['Domaine1']);
        
        $this->assertEquals('valid_user', $user->getUsername());
        $this->assertEquals('hashed_password', $user->getPassword());
        $this->assertContains('ROLE_USER', $user->getRoles());
        $this->assertEquals(['Profil1'], $user->getProfiles());
        $this->assertEquals(['Domaine1'], $user->getDomains());
    }

    /**
     * Test de la création d'un utilisateur avec un username vide
     */
    public function testUserWithEmptyUsername(): void
    {
        $user = new User();
        $user->setUsername('');
        
        $this->assertEquals('', $user->getUsername());
    }

    /**
     * Test de la création d'un utilisateur avec un password vide
     */
    public function testUserWithEmptyPassword(): void
    {
        $user = new User();
        $user->setPassword('');
        
        $this->assertEquals('', $user->getPassword());
    }

    // ========================================================================
    // TESTS DES MÉTHODES D'ERASURE
    // ========================================================================

    /**
     * Test de eraseCredentials()
     */
    public function testEraseCredentials(): void
    {
        $user = new User();
        
        // Cette méthode est vide dans l'implémentation par défaut
        // Elle peut être étendue pour effacer des données sensibles
        $user->eraseCredentials();
        
        // Aucune exception ne doit être levée
        $this->assertTrue(true);
    }

    // ========================================================================
    // TESTS DE SÉRIALISATION
    // ========================================================================

    /**
     * Test de la création d'un utilisateur complet
     */
    public function testCompleteUserCreation(): void
    {
        $user = new User();
        $user->setUsername('complete_user');
        $user->setPassword(password_hash('secure_password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
        $user->setProfiles(['Profil1', 'Profil2']);
        $user->setDomains(['Domaine1', 'Domaine2']);
        
        $this->assertEquals('complete_user', $user->getUsername());
        $this->assertNotEquals('secure_password', $user->getPassword()); // Mot de passe haché
        $this->assertContains('ROLE_USER', $user->getRoles());
        $this->assertContains('ROLE_ADMIN', $user->getRoles());
        $this->assertEquals(['Profil1', 'Profil2'], $user->getProfiles());
        $this->assertEquals(['Domaine1', 'Domaine2'], $user->getDomains());
    }
}
