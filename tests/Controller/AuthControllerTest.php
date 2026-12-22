<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests pour AuthController
 * 
 * Couvre :
 * - Test d'authentification (GET /api/test/auth)
 * - Test de rôle admin (GET /api/test/admin)
 */
class AuthControllerTest extends WebTestCase
{
    private $client;
    private $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager();
    }

    // ========================================================================
    // TESTS DE /api/test/auth
    // ========================================================================

    /**
     * Test que /api/test/auth retourne 401 sans authentification
     */
    public function testAuthEndpointUnauthenticated(): void
    {
        $this->client->request('GET', '/api/test/auth');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('error', $data);
        $this->assertEquals('Unauthorized', $data['error']);
    }

    /**
     * Test que /api/test/auth retourne 200 avec authentification
     */
    public function testAuthEndpointAuthenticated(): void
    {
        $user = $this->createTestUser('ROLE_USER');
        $this->client->loginUser($user);

        $this->client->request('GET', '/api/test/auth');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertResponseIsSuccessful();
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('status', $data);
        $this->assertEquals('authenticated', $data['status']);
        $this->assertArrayHasKey('user', $data);
        $this->assertArrayHasKey('roles', $data);
    }

    // ========================================================================
    // TESTS DE /api/test/admin
    // ========================================================================

    /**
     * Test que /api/test/admin retourne 401 sans authentification
     */
    public function testAdminEndpointUnauthenticated(): void
    {
        $this->client->request('GET', '/api/test/admin');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_UNAUTHORIZED);
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('error', $data);
        $this->assertEquals('Unauthorized', $data['error']);
    }

    /**
     * Test que /api/test/admin retourne 403 avec un utilisateur non-admin
     */
    public function testAdminEndpointNonAdminUser(): void
    {
        $user = $this->createTestUser('ROLE_USER');
        $this->client->loginUser($user);

        $this->client->request('GET', '/api/test/admin');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('error', $data);
        $this->assertEquals('Forbidden', $data['error']);
    }

    /**
     * Test que /api/test/admin retourne 200 avec un utilisateur admin
     */
    public function testAdminEndpointAdminUser(): void
    {
        $user = $this->createTestUser('ROLE_ADMIN');
        $this->client->loginUser($user);

        $this->client->request('GET', '/api/test/admin');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertResponseIsSuccessful();
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('status', $data);
        $this->assertEquals('admin', $data['status']);
        $this->assertArrayHasKey('user', $data);
        $this->assertArrayHasKey('roles', $data);
        $this->assertContains('ROLE_ADMIN', $data['roles']);
    }

    // ========================================================================
    // TESTS AVEC DIFFÉRENTS RÔLES
    // ========================================================================

    /**
     * Test que /api/test/auth accepte n'importe quel rôle authentifié
     */
    public function testAuthEndpointWithMultipleRoles(): void
    {
        $roles = [
            ['ROLE_USER'],
            ['ROLE_ADMIN'],
            ['ROLE_USER', 'ROLE_ADMIN'],
            ['ROLE_SUPER_ADMIN'],
        ];

        foreach ($roles as $roleSet) {
            $user = $this->createTestUser($roleSet);
            $this->client->loginUser($user);

            $this->client->request('GET', '/api/test/auth');
            
            $this->assertResponseStatusCodeSame(Response::HTTP_OK);
            
            $response = $this->client->getResponse();
            $data = json_decode($response->getContent(), true);
            $this->assertEquals('authenticated', $data['status']);
        }
    }

    // ========================================================================
    // MÉTHODES UTILITAIRES
    // ========================================================================

    private function createTestUser(array|string $roles): User
    {
        if (is_string($roles)) {
            $roles = [$roles];
        }

        $user = new User();
        $user->setUsername('test_auth_user_' . uniqid());
        $user->setPassword(password_hash('test_password', PASSWORD_BCRYPT));
        $user->setRoles($roles);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }
}
