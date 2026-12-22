<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use App\Entity\Product;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests pour RankingController
 * 
 * Couvre :
 * - Mise à jour du ranking à partir du fichier tracker
 * - Gestion des erreurs
 * - Autorisation
 */
class RankingControllerTest extends WebTestCase
{
    private $client;
    private $entityManager;
    private $projectDir;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager();
        $this->projectDir = $this->client->getContainer()->getParameter('kernel.project_dir');
    }

    // ========================================================================
    // TESTS D'AUTORISATION
    // ========================================================================

    /**
     * Test que /api/v1/tracker/rank retourne 403 sans authentification
     */
    public function testRankUnauthenticated(): void
    {
        $this->client->request('POST', '/api/v1/tracker/rank');
        
        // Symfony peut retourner 401 ou 403 selon la configuration
        $this->assertTrue(
            $this->client->getResponse()->getStatusCode() === Response::HTTP_UNAUTHORIZED ||
            $this->client->getResponse()->getStatusCode() === Response::HTTP_FORBIDDEN
        );
    }

    /**
     * Test que /api/v1/tracker/rank retourne 403 avec un utilisateur non-admin
     */
    public function testRankNonAdminUser(): void
    {
        $user = $this->createTestUser('ROLE_USER');
        $this->client->loginUser($user);

        $this->client->request('POST', '/api/v1/tracker/rank');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    /**
     * Test que /api/v1/tracker/rank retourne 200 avec un utilisateur admin
     */
    public function testRankAdminUser(): void
    {
        $user = $this->createTestUser('ROLE_ADMIN');
        $this->client->loginUser($user);

        $this->client->request('POST', '/api/v1/tracker/rank');
        
        // Doit retourner 200 ou 400 selon si le fichier existe
        $this->assertTrue(
            $this->client->getResponse()->getStatusCode() === Response::HTTP_OK ||
            $this->client->getResponse()->getStatusCode() === Response::HTTP_BAD_REQUEST
        );
    }

    // ========================================================================
    // TESTS DE TRAITEMENT AVEC FICHIER EXISTANT
    // ========================================================================

    /**
     * Test du traitement avec un fichier tracker.json.log existant
     */
    public function testRankWithExistingFile(): void
    {
        // Créer le répertoire var/log si nécessaire
        $logDir = $this->projectDir . '/var/log';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        // Créer un fichier tracker.json.log de test
        $trackerFile = $this->projectDir . '/var/log/tracker.json.log';
        $testData = [
            [
                'date-time' => date('Y-m-d H:i:s'),
                'page' => '/product',
                'mesure' => 'click',
                'value' => 1,
                'username' => 'test_user',
                'product' => ['id' => 1, 'name' => 'Product 1'],
            ],
        ];
        
        file_put_contents($trackerFile, json_encode($testData[0]) . PHP_EOL);

        $user = $this->createTestUser('ROLE_ADMIN');
        $this->client->loginUser($user);

        $this->client->request('POST', '/api/v1/tracker/rank');
        
        $response = $this->client->getResponse();
        
        // Doit retourner une réponse JSON
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        
        // Si succès, doit contenir un message ou des résultats
        $this->assertArrayHasKey('message', $data) || $this->assertArrayHasKey('products', $data);
    }

    /**
     * Test du traitement avec un fichier tracker.json.log vide
     */
    public function testRankWithEmptyFile(): void
    {
        // Créer le répertoire var/log si nécessaire
        $logDir = $this->projectDir . '/var/log';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        // Créer un fichier vide
        $trackerFile = $this->projectDir . '/var/log/tracker.json.log';
        file_put_contents($trackerFile, '');

        $user = $this->createTestUser('ROLE_ADMIN');
        $this->client->loginUser($user);

        $this->client->request('POST', '/api/v1/tracker/rank');
        
        $response = $this->client->getResponse();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertJson($response->getContent());
    }

    // ========================================================================
    // TESTS DE GESTION DES ERREURS
    // ========================================================================

    /**
     * Test du traitement avec un fichier inexistant
     */
    public function testRankWithNonExistentFile(): void
    {
        // S'assurer que le fichier n'existe pas
        $trackerFile = $this->projectDir . '/var/log/tracker.json.log';
        if (file_exists($trackerFile)) {
            unlink($trackerFile);
        }

        $user = $this->createTestUser('ROLE_ADMIN');
        $this->client->loginUser($user);

        $this->client->request('POST', '/api/v1/tracker/rank');
        
        $response = $this->client->getResponse();
        
        // Doit retourner une erreur 400
        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('error', $data);
        $this->assertStringContainsString('tracker.json.log introuvable', $data['error']);
    }

    // ========================================================================
    // MÉTHODES UTILITAIRES
    // ========================================================================

    private function createTestUser(string $role): User
    {
        $user = new User();
        $user->setUsername('test_ranking_user_' . uniqid());
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles([$role]);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }

    private function createTestProduct(): Product
    {
        $product = new Product();
        $product->setProductName('Test Product');
        $product->setProductDescription('Test Description');
        $product->setNature('test_nature');
        $product->setDomaine('test_domain');
        $product->setValide(true);
        $product->setRanking(0);
        
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        return $product;
    }
}
