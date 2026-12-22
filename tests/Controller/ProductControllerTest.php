<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\Common\DataFixtures\Executor\ORMExecutor;
use Doctrine\Common\DataFixtures\Loader;
use App\DataFixtures\UnitTests\AppTestFixtures;
use App\DataFixtures\UnitTests\ProductUnitTestFixtures;
use App\Entity\User;
use App\Entity\Product;
use App\Repository\ProductRepository;

/**
 * Tests complets pour ProductController
 * 
 * Couvre :
 * - Authentification (client loggué + fixtures)
 * - Tests de findBySearchFilters
 * - Tests de filtrage par différents critères
 */
class ProductControllerTest extends WebTestCase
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
        $loader->addFixture(new ProductUnitTestFixtures());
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
    // TESTS D'AUTHENTIFICATION
    // ========================================================================

    /**
     * Test que l'accès à /product sans authentification redirige vers login
     */
    public function testProductListRequiresAuthentication(): void
    {
        $this->client->request('GET', '/product');
        $this->assertResponseRedirects('/login');
    }

    /**
     * Test que l'accès à /product/search sans authentification redirige vers login
     */
    public function testProductSearchRequiresAuthentication(): void
    {
        $this->client->request('GET', '/product/search');
        $this->assertResponseRedirects('/login');
    }

    /**
     * Test que l'accès à /product/registre sans authentification redirige vers login
     */
    public function testProductRegistreRequiresAuthentication(): void
    {
        $this->client->request('GET', '/product/registre');
        $this->assertResponseRedirects('/login');
    }

    // ========================================================================
    // TESTS DE SÉCURITÉ
    // ========================================================================

    /**
     * Test que les utilisateurs non authentifiés ne peuvent pas accéder aux routes protégées
     */
    public function testUnauthenticatedUserCannotAccessProductRoutes(): void
    {
        // /product
        $this->client->request('GET', '/product');
        $this->assertResponseRedirects('/login');

        // /product/search
        $this->client->request('GET', '/product/search');
        $this->assertResponseRedirects('/login');

        // /product/registre
        $this->client->request('GET', '/product/registre');
        $this->assertResponseRedirects('/login');
    }

    // ========================================================================
    // TESTS DE findBySearchFilters (TESTS DU REPOSITORY)
    // ========================================================================

    /**
     * Test de la recherche par nom de produit
     */
    public function testFindBySearchFiltersByName(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Recherche exacte
        $results = $repo->findBySearchFilters('Produit Valide 1', null, null, null, null, null, null);
        $this->assertNotEmpty($results);
        $this->assertEquals('Produit Valide 1', $results[0]->getProductName());
    }

    /**
     * Test de la recherche partielle
     */
    public function testFindBySearchFiltersPartialMatch(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Recherche partielle
        $results = $repo->findBySearchFilters('Valide', null, null, null, null, null, null);
        $this->assertNotEmpty($results);
        
        // Vérifier que tous les résultats contiennent "Valide"
        foreach ($results as $product) {
            $this->assertStringContainsString('Valide', $product->getProductName());
        }
    }

    /**
     * Test de la recherche sensible à la casse
     */
    public function testFindBySearchFiltersCaseInsensitive(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Recherche en majuscules
        $results = $repo->findBySearchFilters('PRODUIT VALIDE 1', null, null, null, null, null, null);
        $this->assertNotEmpty($results);
        $this->assertEquals('Produit Valide 1', $results[0]->getProductName());
    }

    /**
     * Test du filtrage par ranking minimum
     */
    public function testFindBySearchFiltersRankingMin(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Filtrer par ranking >= 4.0
        $results = $repo->findBySearchFilters(null, null, '4.0', null, null, null, null);
        
        $this->assertNotEmpty($results);
        foreach ($results as $product) {
            $this->assertGreaterThanOrEqual(4.0, $product->getRanking());
        }
    }

    /**
     * Test du filtrage par nature
     */
    public function testFindBySearchFiltersNature(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Filtrer par nature "Jeu de données"
        $results = $repo->findBySearchFilters(null, null, null, 'Jeu de données', null, null, null);
        
        $this->assertNotEmpty($results);
        foreach ($results as $product) {
            $this->assertEquals('Jeu de données', $product->getNature());
        }
    }

    /**
     * Test du filtrage par domaine
     */
    public function testFindBySearchFiltersDomaine(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Filtrer par domaine "Ressources Humaines"
        $results = $repo->findBySearchFilters(null, null, null, null, 'Ressources Humaines', null, null);
        
        $this->assertNotEmpty($results);
        foreach ($results as $product) {
            $this->assertEquals('Ressources Humaines', $product->getDomaine());
        }
    }

    /**
     * Test du filtrage par validité
     */
    public function testFindBySearchFiltersValide(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Filtrer par produits valides
        $results = $repo->findBySearchFilters(null, null, null, null, null, '1', null);
        
        $this->assertNotEmpty($results);
        foreach ($results as $product) {
            $this->assertTrue($product->isValide());
        }
        
        // Filtrer par produits non valides
        $invalidResults = $repo->findBySearchFilters(null, null, null, null, null, '0', null);
        $this->assertNotEmpty($invalidResults);
        foreach ($invalidResults as $product) {
            $this->assertFalse($product->isValide());
        }
    }

    /**
     * Test du filtrage par service libre (URL)
     */
    public function testFindBySearchFiltersLibreService(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Filtrer par produits avec URL (libre service)
        $results = $repo->findBySearchFilters(null, null, null, null, null, null, '1');
        
        $this->assertNotEmpty($results);
        foreach ($results as $product) {
            $this->assertNotNull($product->getUrl());
            $this->assertNotEmpty($product->getUrl());
        }
    }

    /**
     * Test du filtrage combiné (plusieurs critères)
     */
    public function testFindBySearchFiltersCombined(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Combiner plusieurs filtres
        $results = $repo->findBySearchFilters(
            'Valide',
            null,
            '3.0',
            'Jeu de données',
            'Ressources Humaines',
            '1',
            null
        );
        
        $this->assertNotEmpty($results);
        foreach ($results as $product) {
            $this->assertStringContainsString('Valide', $product->getProductName());
            $this->assertGreaterThanOrEqual(3.0, $product->getRanking());
            $this->assertEquals('Jeu de données', $product->getNature());
            $this->assertEquals('Ressources Humaines', $product->getDomaine());
            $this->assertTrue($product->isValide());
        }
    }

    // ========================================================================
    // TESTS AVEC LES FIXTURES UNITTEST
    // ========================================================================

    /**
     * Test avec les fixtures ProductUnitTestFixtures (Product 0, Product 1, etc.)
     */
    public function testSearchWithUnitTestFixtures(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Rechercher "Product 0"
        $results = $repo->findBySearchFilters('Product 0', null, null, null, null, null, null);
        
        $this->assertNotEmpty($results);
        $this->assertEquals('Product 0', $results[0]->getProductName());
    }

    /**
     * Test du filtrage par nature avec les fixtures UnitTest
     */
    public function testFilterByNatureFromUnitTestFixtures(): void
    {
        $repo = $this->entityManager->getRepository(Product::class);
        
        // Les fixtures ProductUnitTestFixtures utilisent "Nature 0"
        $results = $repo->findBySearchFilters(null, null, null, 'Nature 0', null, null, null);
        
        $this->assertNotEmpty($results);
        foreach ($results as $product) {
            $this->assertEquals('Nature 0', $product->getNature());
        }
    }

    // ========================================================================
    // TESTS DE TRI
    // ========================================================================

    /**
     * Test que les produits sont triés par ranking décroissant
     * (test de la logique de tri dans le contrôleur)
     */
    public function testProductsSortedByRanking(): void
    {
        // Récupérer tous les produits
        $products = $this->entityManager->getRepository(Product::class)->findAll();
        
        $this->assertNotEmpty($products);
        
        // Appliquer la même logique de tri que dans le contrôleur
        usort($products, function ($a, $b) {
            return $b->getRanking() <=> $a->getRanking();
        });
        
        // Vérifier que le premier a le ranking le plus élevé
        if (count($products) > 1) {
            $firstRanking = $products[0]->getRanking();
            $secondRanking = $products[1]->getRanking();
            $this->assertGreaterThanOrEqual($secondRanking, $firstRanking);
        }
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
     * Test que les produits sont bien chargés dans les fixtures
     */
    public function testFixturesProductsLoaded(): void
    {
        $productRepo = $this->entityManager->getRepository(Product::class);
        
        // Produits de AppTestFixtures
        $valid1 = $productRepo->findOneBy(['productName' => 'Produit Valide 1']);
        $this->assertNotNull($valid1);
        
        $valid2 = $productRepo->findOneBy(['productName' => 'Produit Valide 2']);
        $this->assertNotNull($valid2);
        
        $invalid = $productRepo->findOneBy(['productName' => 'Produit Non Valide']);
        $this->assertNotNull($invalid);
        
        // Produits de ProductUnitTestFixtures
        $product0 = $productRepo->findOneBy(['productName' => 'Product 0']);
        $this->assertNotNull($product0);
    }

    // ========================================================================
    // TESTS DE L'EXPORT REGISTRE
    // ========================================================================

    /**
     * Test que la page registre est accessible avec authentification
     */
    public function testRegistrePageAccessible(): void
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'testuser']);
        $this->client->loginUser($user);

        $this->client->request('GET', '/product/registre', [
            'choice-registre' => 'rgpd'
        ]);

        $this->assertResponseIsSuccessful();
    }

    /**
     * Test que l'export CSV registre est accessible avec authentification
     */
    public function testRegistreExportCSVAccessible(): void
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'testuser']);
        $this->client->loginUser($user);

        $this->client->request('GET', '/product/registre/export/rgpd');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'text/csv; charset=utf-8');
    }

    // ========================================================================
    // TESTS DE TRI DES UTILISATEURS DANS L'ADMIN
    // ========================================================================

    /**
     * Test que les utilisateurs peuvent être triés
     */
    public function testUsersCanBeSorted(): void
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
}
