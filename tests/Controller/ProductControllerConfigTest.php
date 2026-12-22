<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Test fonctionnel pour vérifier que les contrôleurs utilisent correctement
 * les nouveaux services de configuration
 */
class ProductControllerConfigTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->client = static::createClient();
        $container = static::getContainer();
        
        // Create database schema if it doesn't exist
        $entityManager = $container->get('doctrine')->getManager();
        $schemaTool = new \Doctrine\ORM\Tools\SchemaTool($entityManager);
        $schemaManager = $entityManager->getConnection()->getSchemaManager();
        
        // Check if user table exists
        $tables = $schemaManager->listTables();
        $tableNames = array_map(fn($t) => $t->getName(), $tables);
        
        if (!in_array('user', $tableNames, true)) {
            $schemaTool->createSchema($entityManager->getMetadataFactory()->getAllMetadata());
        }
        
        // Create test user with ROLE_USER
        $testUser = new User();
        $testUser->setUsername('testuser' . uniqid());
        
        // Hash password
        $passwordHasher = $container->get(UserPasswordHasherInterface::class);
        $hashedPassword = $passwordHasher->hashPassword($testUser, 'testpass');
        $testUser->setPassword($hashedPassword);
        $testUser->setRoles(['ROLE_USER']);
        
        // Persist user
        $entityManager->persist($testUser);
        $entityManager->flush();
        
        // Login user
        $this->client->loginUser($testUser);
    }

    protected function tearDown(): void
    {
        // Clean up test user
        $container = static::getContainer();
        $entityManager = $container->get('doctrine')->getManager();
        $user = $entityManager->getRepository(User::class)->findOneBy([], ['id' => 'DESC']);
        if ($user) {
            $entityManager->remove($user);
            $entityManager->flush();
        }
        
        parent::tearDown();
        
        // Ensure client is closed
        $this->client = null;
    }

    public function testProductListRouteWorks(): void
    {
        $this->client->request('GET', '/product');

        // Vérifie que la réponse est OK (200)
        $this->assertResponseIsSuccessful();
    }

    public function testProductSearchRouteWorks(): void
    {
        $this->client->request('GET', '/product/search');

        // Vérifie que la réponse est OK (200)
        $this->assertResponseIsSuccessful();
    }

    public function testCreateProductRouteWorks(): void
    {
        $this->client->request('GET', '/product/create');

        // Vérifie que la réponse est OK (200)
        $this->assertResponseIsSuccessful();
    }

    public function testContactRouteWorks(): void
    {
        $this->client->request('GET', '/contact');

        // Vérifie que la réponse est OK (200)
        $this->assertResponseIsSuccessful();
    }

    public function testRegistreProductRouteWorks(): void
    {
        $this->client->request('GET', '/product/registre', ['choice-registre' => 'rgpd']);

        // Vérifie que la réponse est OK (200)
        $this->assertResponseIsSuccessful();
    }

    public function testRegistreExportRouteWorks(): void
    {
        $this->client->request('GET', '/product/registre/export/rgpd');

        // Vérifie que la réponse est OK (200)
        $this->assertResponseIsSuccessful();
    }
}
