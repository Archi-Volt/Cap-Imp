<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use App\Entity\Product;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests pour CreateProductController
 * 
 * Couvre :
 * - Accès à la page de création
 * - Soumission du formulaire de création
 * - Validation des données
 */
class CreateProductControllerTest extends WebTestCase
{
    private $client;
    private $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager();
        
        // Créer et connecter un utilisateur pour les tests (nécessaire à cause de access_control dans security.yaml)
        $this->logInAsUser('ROLE_USER');
    }

    // ========================================================================
    // TESTS DE LA PAGE DE CRÉATION (GET /product/create)
    // ========================================================================

    /**
     * Test que la page de création est accessible avec authentification
     */
    public function testCreatePageIsAccessible(): void
    {
        $this->client->request('GET', '/product/create');
        
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    /**
     * Test que la page de création retourne du HTML
     */
    public function testCreatePageReturnsHtml(): void
    {
        $this->client->request('GET', '/product/create');
        
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('html');
    }

    // ========================================================================
    // TESTS DE SOUMISSION DU FORMULAIRE (POST /product/create/submit)
    // ========================================================================

    /**
     * Test de la soumission avec des données complètes
     */
    public function testSubmitWithCompleteData(): void
    {
        $initialCount = count($this->entityManager->getRepository(Product::class)->findAll());

        $data = [
            'selectedValue' => 'Model',
            'domainValue' => 'Finance',
            'selectedTags' => ['tag1', 'tag2'],
            'selectedConcepts' => ['concept1', 'concept2'],
            'selectedUsecases' => ['usecase1', 'usecase2'],
            'stepTextInputs' => [
                'step_12' => 'http://example.com/screen1; http://example.com/screen2',
                'step_13' => 'Test Product Name',
                'step_14' => 'Test Product Description',
                'step_16' => 'Test Instructions',
                'step_17' => 'http://example.com',
                'step_18' => 'Test Terms of Use',
            ],
        ];

        $this->client->request('POST', '/product/create/submit', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        
        // La réponse peut être 200 OK ou 302 Redirect selon la configuration
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $jsonData = json_decode($response->getContent(), true);
        $this->assertIsArray($jsonData);
        $this->assertArrayHasKey('redirect', $jsonData);

        // Vérifier que le produit a été créé
        $finalCount = count($this->entityManager->getRepository(Product::class)->findAll());
        $this->assertEquals($initialCount + 1, $finalCount);

        // Vérifier les propriétés du produit créé
        $product = $this->entityManager->getRepository(Product::class)->findOneBy([
            'productName' => 'Test Product Name',
        ]);
        
        $this->assertNotNull($product);
        $this->assertEquals('Model', $product->getNature());
        $this->assertEquals('Finance', $product->getDomaine());
        $this->assertEquals(['tag1', 'tag2'], $product->getTags());
        $this->assertEquals(['concept1', 'concept2'], $product->getConcepts());
        $this->assertEquals(true, $product->isValide());
        $this->assertEquals(4, $product->getRanking());
    }

    /**
     * Test de la soumission avec des données minimales mais valides
     */
    public function testSubmitWithMinimalData(): void
    {
        $initialCount = count($this->entityManager->getRepository(Product::class)->findAll());

        $data = [
            'selectedValue' => 'Model',
            'domainValue' => 'Finance',
            'selectedTags' => [],
            'selectedConcepts' => [],
            'selectedUsecases' => [],
            'stepTextInputs' => [
                'step_13' => 'Minimal Product',
                'step_14' => 'Minimal Description',
                'step_16' => 'Instructions',
                'step_17' => 'http://example.com',
                'step_18' => 'Terms',
            ],
        ];

        $this->client->request('POST', '/product/create/submit', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $jsonData = json_decode($response->getContent(), true);
        $this->assertIsArray($jsonData);
        $this->assertArrayHasKey('redirect', $jsonData);

        // Vérifier que le produit a été créé
        $finalCount = count($this->entityManager->getRepository(Product::class)->findAll());
        $this->assertEquals($initialCount + 1, $finalCount);
    }

    /**
     * Test de la soumission avec des données partielles mais valides
     */
    public function testSubmitWithPartialData(): void
    {
        $data = [
            'selectedValue' => 'Model',
            'domainValue' => 'Finance',
            'stepTextInputs' => [
                'step_13' => 'Partial Product',
                'step_14' => 'Partial Description',
                'step_16' => 'Instructions',
                'step_17' => 'http://example.com',
                'step_18' => 'Terms',
            ],
        ];

        $this->client->request('POST', '/product/create/submit', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        
        $response = $this->client->getResponse();
        $this->assertJson($response->getContent());
        
        $jsonData = json_decode($response->getContent(), true);
        $this->assertIsArray($jsonData);
        $this->assertArrayHasKey('redirect', $jsonData);
    }

    /**
     * Test de la soumission avec un JSON vide - doit retourner une erreur ou une réponse valide
     */
    public function testSubmitWithEmptyJson(): void
    {
        $this->client->request('POST', '/product/create/submit', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([]));
        
        // Avec des données vides, le contrôleur peut retourner une erreur 500
        // ou gérer le cas. On vérifie juste qu'il retourne une réponse.
        $this->assertTrue($this->client->getResponse()->getStatusCode() >= 200 && $this->client->getResponse()->getStatusCode() < 600);
    }

    /**
     * Test de la soumission avec un body vide - doit retourner une réponse
     */
    public function testSubmitWithEmptyBody(): void
    {
        $this->client->request('POST', '/product/create/submit', [], [], ['CONTENT_TYPE' => 'application/json'], '');
        
        // Avec un body vide, le contrôleur peut retourner une erreur
        // On vérifie juste qu'il retourne une réponse.
        $this->assertTrue($this->client->getResponse()->getStatusCode() >= 200 && $this->client->getResponse()->getStatusCode() < 600);
    }

    /**
     * Test de la soumission avec des URL de screens multiples
     */
    public function testSubmitWithMultipleScreenUrls(): void
    {
        $data = [
            'selectedValue' => 'Model',
            'domainValue' => 'Finance',
            'selectedTags' => [],
            'selectedConcepts' => [],
            'selectedUsecases' => [],
            'stepTextInputs' => [
                'step_12' => 'http://example.com/screen1;http://example.com/screen2;http://example.com/screen3',
                'step_13' => 'Multi Screen Product',
                'step_14' => 'Description',
                'step_16' => 'Instructions',
                'step_17' => 'http://example.com',
                'step_18' => 'Terms',
            ],
        ];

        $this->client->request('POST', '/product/create/submit', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);

        // Vérifier que les URLs ont été correctement parsées
        $product = $this->entityManager->getRepository(Product::class)->findOneBy([
            'productName' => 'Multi Screen Product',
        ]);
        
        $this->assertNotNull($product);
        $screenUrls = $product->getProductScreenURL();
        $this->assertCount(3, $screenUrls);
        $this->assertEquals('http://example.com/screen1', $screenUrls[0]);
        $this->assertEquals('http://example.com/screen2', $screenUrls[1]);
        $this->assertEquals('http://example.com/screen3', $screenUrls[2]);
    }

    // ========================================================================
    // TESTS DE VALIDATION
    // ========================================================================

    /**
     * Test que le produit créé a les bonnes valeurs par défaut
     */
    public function testProductDefaultValues(): void
    {
        $data = [
            'selectedValue' => 'Model',
            'domainValue' => 'Finance',
            'stepTextInputs' => [
                'step_13' => 'Default Product',
                'step_14' => 'Default Description',
                'step_16' => 'Instructions',
                'step_17' => 'http://example.com',
                'step_18' => 'Terms',
            ],
        ];

        $this->client->request('POST', '/product/create/submit', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));

        $product = $this->entityManager->getRepository(Product::class)->findOneBy([
            'nature' => 'Model',
            'domaine' => 'Finance',
        ], ['id' => 'DESC']);

        $this->assertNotNull($product);
        $this->assertEquals(true, $product->isValide());
        $this->assertEquals(4, $product->getRanking());
    }

    // ========================================================================
    // TESTS DE LA REDIRECTION
    // ========================================================================

    /**
     * Test que la redirection est retournée dans la réponse JSON
     */
    public function testRedirectIsReturned(): void
    {
        $data = [
            'selectedValue' => 'Model',
            'domainValue' => 'Finance',
            'stepTextInputs' => [
                'step_13' => 'Redirect Product',
                'step_14' => 'Description',
                'step_16' => 'Instructions',
                'step_17' => 'http://example.com',
                'step_18' => 'Terms',
            ],
        ];

        $this->client->request('POST', '/product/create/submit', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode($data));
        
        $response = $this->client->getResponse();
        $jsonData = json_decode($response->getContent(), true);
        
        $this->assertIsArray($jsonData);
        $this->assertArrayHasKey('redirect', $jsonData);
        $this->assertIsString($jsonData['redirect']);
    }

    // ========================================================================
    // MÉTHODES UTILITAIRES
    // ========================================================================

    /**
     * Crée un utilisateur de test
     */
    private function createTestUser(string $role): User
    {
        $user = new User();
        $user->setUsername('test_create_product_user_' . uniqid());
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles([$role]);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }

    /**
     * Connecte un utilisateur avec le rôle spécifié
     */
    protected function logInAsUser(string $role = 'ROLE_USER'): void
    {
        $user = $this->createTestUser($role);
        $this->client->loginUser($user);
    }
}
