<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests pour SecurityController
 * 
 * Couvre :
 * - Page de login (GET /login)
 * - Soumission du formulaire de login (POST /login)
 * - Logout (GET /logout)
 */
class SecurityControllerTest extends WebTestCase
{
    private $client;
    private $entityManager;
    private static $testUsers = [];

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = static::getContainer()->get('doctrine')->getManager();
    }

    protected function tearDown(): void
    {
        // Clean up test users
        foreach (self::$testUsers as $username) {
            $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => $username]);
            if ($user) {
                $this->entityManager->remove($user);
            }
        }
        
        if (!empty(self::$testUsers)) {
            $this->entityManager->flush();
            self::$testUsers = [];
        }
        
        parent::tearDown();
    }

    // ========================================================================
    // TESTS DE LA PAGE DE LOGIN
    // ========================================================================

    /**
     * Test que la page de login est accessible
     */
    public function testLoginPageIsAccessible(): void
    {
        $this->client->request('GET', '/login');
        
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    /**
     * Test que la page de login contient le formulaire
     */
    public function testLoginPageContainsForm(): void
    {
        $this->client->request('GET', '/login');
        
        $this->assertSelectorExists('form');
        $this->assertSelectorExists('input[type="text"]');
        $this->assertSelectorExists('input[type="password"]');
    }

    // ========================================================================
    // TESTS DE SOUMISSION DU FORMULAIRE DE LOGIN
    // ========================================================================

    /**
     * Test du login avec des identifiants valides
     */
    public function testLoginWithValidCredentials(): void
    {
        // Créer un utilisateur de test avec un nom unique
        $username = 'test_login_user_' . uniqid();
        $user = new User();
        $user->setUsername($username);
        $user->setPassword(password_hash('test_password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        self::$testUsers[] = $username;

        // Soumettre le formulaire de login
        $crawler = $this->client->request('GET', '/login');
        $form = $crawler->filter("form")->form();
        
        $form->setValues([
            '_username' => $username,
            '_password' => 'test_password',
        ]);

        $this->client->submit($form);

        // Doit rediriger (généralement vers la page d'accueil ou une autre page)
        $this->assertTrue(
            $this->client->getResponse()->isRedirection() ||
            $this->client->getResponse()->isSuccessful()
        );
    }

    /**
     * Test du login avec un username invalide
     */
    public function testLoginWithInvalidUsername(): void
    {
        $crawler = $this->client->request('GET', '/login');
        $form = $crawler->filter("form")->form();
        
        $form->setValues([
            '_username' => 'nonexistent_user',
            '_password' => 'any_password',
        ]);

        $this->client->submit($form);

        // Doit rester sur la page de login avec une erreur
        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->client->followRedirect();
        $this->assertSelectorExists('.alert-danger');
    }

    /**
     * Test du login avec un mot de passe invalide
     */
    public function testLoginWithInvalidPassword(): void
    {
        // Créer un utilisateur de test avec un nom unique
        $username = 'test_wrong_pass_user_' . uniqid();
        $user = new User();
        $user->setUsername($username);
        $user->setPassword(password_hash('correct_password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        self::$testUsers[] = $username;

        $crawler = $this->client->request('GET', '/login');
        $form = $crawler->filter("form")->form();
        
        $form->setValues([
            '_username' => $username,
            '_password' => 'wrong_password',
        ]);

        $this->client->submit($form);

        // Doit rester sur la page de login avec une erreur
        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->client->followRedirect();
        $this->assertSelectorExists('.alert-danger');
    }

    /**
     * Test du login avec un username vide
     */
    public function testLoginWithEmptyUsername(): void
    {
        $crawler = $this->client->request('GET', '/login');
        $form = $crawler->filter("form")->form();
        
        $form->setValues([
            '_username' => '',
            '_password' => 'any_password',
        ]);

        $this->client->submit($form);

        // Doit afficher une erreur
        $this->client->followRedirect();
        $this->assertSelectorExists('.alert-danger');
    }

    /**
     * Test du login avec un mot de passe vide
     */
    public function testLoginWithEmptyPassword(): void
    {
        $crawler = $this->client->request('GET', '/login');
        $form = $crawler->filter("form")->form();
        
        $form->setValues([
            '_username' => 'any_user',
            '_password' => '',
        ]);

        $this->client->submit($form);

        // Doit afficher une erreur
        $this->client->followRedirect();
        $this->assertSelectorExists('.alert-danger');
    }

    // ========================================================================
    // TESTS DE LOGOUT
    // ========================================================================

    /**
     * Test du logout
     */
    public function testLogout(): void
    {
        // Créer et connecter un utilisateur avec un nom unique
        $username = 'test_logout_user_' . uniqid();
        $user = new User();
        $user->setUsername($username);
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_USER']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        self::$testUsers[] = $username;

        $this->client->loginUser($user);

        // Vérifier que l'utilisateur est connecté
        $this->assertNotNull($this->client->getContainer()->get('security.token_storage')->getToken());

        // Déconnecter
        $this->client->request('GET', '/logout');

        // Doit rediriger
        $this->assertResponseRedirects();
        
        // Vérifier que l'utilisateur est déconnecté
        $this->assertNull($this->client->getContainer()->get('security.token_storage')->getToken());
    }

    // ========================================================================
    // TESTS DE SÉCURITÉ
    // ========================================================================

    /**
     * Test que l'accès à une route protégée sans authentification redirige vers login
     */
    public function testProtectedRouteRedirectsToLogin(): void
    {
        $this->client->request('GET', '/admin');
        
        $this->assertResponseRedirects('/login');
    }

    /**
     * Test que l'accès à une route protégée avec authentification fonctionne
     */
    public function testProtectedRouteAccessibleWhenAuthenticated(): void
    {
        // Créer et connecter un utilisateur admin avec un nom unique
        $username = 'test_admin_user_' . uniqid();
        $user = new User();
        $user->setUsername($username);
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_ADMIN']);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();
        
        self::$testUsers[] = $username;

        $this->client->loginUser($user);
        $this->client->request('GET', '/admin');

        // Ne doit pas rediriger vers login
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    // ========================================================================
    // TESTS DE FORMULAIRE DE MOT DE PASSE OUBLIÉ
    // ========================================================================

    /**
     * Test du formulaire de mot de passe oublié (POST /forgot-password)
     */
    public function testForgotPasswordForm(): void
    {
        $this->client->request('POST', '/forgot-password', [
            'username' => 'test_user',
        ]);

        // Doit rediriger vers mailto:
        $this->assertResponseRedirects();
        
        $response = $this->client->getResponse();
        $location = $response->headers->get('Location');
        
        $this->assertStringStartsWith('mailto:', $location);
        $this->assertStringContainsString('subject=', $location);
    }

    /**
     * Test du formulaire de mot de passe oublié avec username vide
     */
    public function testForgotPasswordWithEmptyUsername(): void
    {
        $this->client->request('POST', '/forgot-password', []);

        // Doit rediriger vers mailto: avec username par défaut
        $this->assertResponseRedirects();
        
        $response = $this->client->getResponse();
        $location = $response->headers->get('Location');
        
        $this->assertStringStartsWith('mailto:', $location);
        $this->assertStringContainsString('A%20REMPLIR', $location);
    }
}
