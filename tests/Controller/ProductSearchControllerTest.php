<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use App\Entity\Product;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests pour ProductSearchController
 * 
 * Couvre :
 * - Recherche de produits avec divers filtres
 * - Validation des paramètres
 * - Pagination
 * - Gestion des erreurs
 */
class ProductSearchControllerTest extends WebTestCase
{
    private $client;
    private $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager();

        // Créer un utilisateur admin pour les tests authentifiés
        $this->createAdminUser();
    }

    // ========================================================================
    // TESTS DE VALIDATION DES PARAMÈTRES
    // ========================================================================

    /**
     * Test que le paramètre 'valide' doit être 'true' ou 'false'
     */
    public function testInvalidValideParameter(): void
    {
        $this->client->request('GET', '/api/v1/product?valide=invalid');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('error', $data);
        $this->assertStringContainsString('Parameter valide must be true or false', $data['error']);
    }

    /**
     * Test que le paramètre 'page' doit être un entier positif
     */
    public function testInvalidPageParameter(): void
    {
        $this->client->request('GET', '/api/v1/product?page=abc');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        $this->assertStringContainsString('Parameter page must be a positive integer', $data['error']);
    }

    /**
     * Test que le paramètre 'page' vide est traité comme 0
     */
    public function testEmptyPageParameter(): void
    {
        $this->client->request('GET', '/api/v1/product?page=');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    /**
     * Test que le paramètre 'limit' doit être un entier
     */
    public function testInvalidLimitParameter(): void
    {
        $this->client->request('GET', '/api/v1/product?limit=abc');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        $this->assertStringContainsString('Parameter limit must be an integer', $data['error']);
    }

    /**
     * Test que le paramètre 'limit' ne peut pas dépasser 50
     */
    public function testLimitExceedsMaximum(): void
    {
        $this->client->request('GET', '/api/v1/product?limit=100');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_BAD_REQUEST);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        $this->assertStringContainsString('Parameter limit must not exceed 50', $data['error']);
    }

    /**
     * Test que le paramètre 'limit' vide est traité comme 50
     */
    public function testEmptyLimitParameter(): void
    {
        $this->client->request('GET', '/api/v1/product?limit=');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    // ========================================================================
    // TESTS DE RECHERCHE
    // ========================================================================

    /**
     * Test de la recherche sans filtres
     */
    public function testSearchWithoutFilters(): void
    {
        $this->client->request('GET', '/api/v1/product');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertResponseIsSuccessful();
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $data = json_decode($response->getContent(), true);
        $this->assertIsArray($data);
    }

    /**
     * Test de la recherche avec le filtre 'valide=true'
     */
    public function testSearchWithValideTrue(): void
    {
        $this->client->request('GET', '/api/v1/product?valide=true');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        
        // Tous les produits retournés doivent avoir valide = true
        foreach ($data as $product) {
            $this->assertTrue($product['valide'] ?? false);
        }
    }

    /**
     * Test de la recherche avec le filtre 'valide=false'
     */
    public function testSearchWithValideFalse(): void
    {
        $this->client->request('GET', '/api/v1/product?valide=false');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        
        // Tous les produits retournés doivent avoir valide = false
        foreach ($data as $product) {
            $this->assertFalse($product['valide'] ?? true);
        }
    }

    /**
     * Test de la recherche avec le filtre 'domain'
     */
    public function testSearchWithDomainFilter(): void
    {
        $this->client->request('GET', '/api/v1/product?domain=test_domain');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        
        // Tous les produits retournés doivent avoir domaine = 'test_domain'
        foreach ($data as $product) {
            $this->assertEquals('test_domain', $product['domaine'] ?? null);
        }
    }

    /**
     * Test de la recherche avec le filtre 'domaine' (version française)
     */
    public function testSearchWithDomaineFilter(): void
    {
        $this->client->request('GET', '/api/v1/product?domaine=test_domain');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    /**
     * Test de la recherche avec le filtre 'nature'
     */
    public function testSearchWithNatureFilter(): void
    {
        $this->client->request('GET', '/api/v1/product?nature=test_nature');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        
        // Tous les produits retournés doivent avoir nature = 'test_nature'
        foreach ($data as $product) {
            $this->assertEquals('test_nature', $product['nature'] ?? null);
        }
    }

    // ========================================================================
    // TESTS DE PAGINATION
    // ========================================================================

    /**
     * Test de la pagination avec page=0 et limit=10
     */
    public function testPaginationFirstPage(): void
    {
        $this->client->request('GET', '/api/v1/product?page=0&limit=10');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        
        // Doit retourner au maximum 10 produits
        $this->assertLessThanOrEqual(10, count($data));
    }

    /**
     * Test de la pagination avec page=1
     */
    public function testPaginationSecondPage(): void
    {
        $this->client->request('GET', '/api/v1/product?page=1&limit=10');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    // ========================================================================
    // TESTS DE COMBINAISON DE FILTRES
    // ========================================================================

    /**
     * Test de la combinaison de plusieurs filtres
     */
    public function testCombinedFilters(): void
    {
        $this->client->request('GET', '/api/v1/product?valide=true&nature=test_nature&page=0&limit=20');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        
        // Tous les produits doivent satisfaire tous les filtres
        foreach ($data as $product) {
            $this->assertTrue($product['valide'] ?? false);
            $this->assertEquals('test_nature', $product['nature'] ?? null);
        }
    }

    // ========================================================================
    // TESTS DE STRUCTURE DE LA RÉPONSE
    // ========================================================================

    /**
     * Test que la structure de la réponse est correcte
     */
    public function testResponseStructure(): void
    {
        // Créer un produit de test
        $product = $this->createTestProduct();

        $this->client->request('GET', '/api/v1/product');
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $data = json_decode($response->getContent(), true);
        
        $this->assertIsArray($data);
        
        // Vérifier la structure du premier produit
        if (!empty($data)) {
            $firstProduct = $data[0];
            
            $this->assertArrayHasKey('id', $firstProduct);
            $this->assertArrayHasKey('productName', $firstProduct);
            $this->assertArrayHasKey('productDescription', $firstProduct);
            $this->assertArrayHasKey('domaine', $firstProduct);
            $this->assertArrayHasKey('nature', $firstProduct);
            $this->assertArrayHasKey('valide', $firstProduct);
            $this->assertArrayHasKey('ranking', $firstProduct);
        }
    }

    // ========================================================================
    // MÉTHODES UTILITAIRES
    // ========================================================================

    private function createAdminUser(): User
    {
        $user = new User();
        $user->setUsername('test_admin_search_user_' . uniqid());
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles(['ROLE_ADMIN']);
        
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
        $product->setRanking(5.0);
        $product->setProductInstructions('Test Instructions');
        $product->setProductTermsofuse('Test Terms');
        $product->setUrl('http://example.com');
        
        $this->entityManager->persist($product);
        $this->entityManager->flush();

        return $product;
    }
}
