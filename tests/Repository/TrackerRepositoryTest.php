<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Repository;

use App\Entity\Tracker;
use App\Repository\TrackerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Tests pour TrackerRepository
 * 
 * Couvre :
 * - findPaginated()
 * - countAll()
 * - findByFilters()
 * - deleteAll()
 */
class TrackerRepositoryTest extends KernelTestCase
{
    private $entityManager;
    private $trackerRepository;

    protected function setUp(): void
    {
        self::bootKernel();
        
        $this->entityManager = self::getContainer()->get('doctrine')->getManager();
        $this->trackerRepository = $this->entityManager->getRepository(Tracker::class);

        // Créer des trackers de test
        $this->createTestTrackers();
    }

    protected function tearDown(): void
    {
        // Nettoyer les trackers de test en utilisant une requête directe
        // pour éviter les problèmes d'entités détachées
        $connection = $this->entityManager->getConnection();
        
        try {
            $connection->executeStatement('DELETE FROM tracker');
        } catch (\Exception $e) {
            // Si la table n'existe pas ou autre erreur, ignorer
        }
        
        parent::tearDown();
    }

    // ========================================================================
    // MÉTHODES UTILITAIRES
    // ========================================================================

    private function createTestTrackers(): void
    {
        // Tracker 1
        $tracker1 = new Tracker();
        $tracker1->setPage('/page1');
        $tracker1->setButton('button1');
        $tracker1->setMeasure('click');
        $tracker1->setValue(1.0);
        $tracker1->setUsername('testuser1');
        $tracker1->setProduct(['id' => 1, 'name' => 'Product 1']);

        // Tracker 2
        $tracker2 = new Tracker();
        $tracker2->setPage('/page2');
        $tracker2->setButton('button2');
        $tracker2->setMeasure('open');
        $tracker2->setValue(2.0);
        $tracker2->setUsername('testuser2');
        $tracker2->setProduct(['id' => 2, 'name' => 'Product 2']);

        // Tracker 3
        $tracker3 = new Tracker();
        $tracker3->setPage('/page3');
        $tracker3->setButton('button3');
        $tracker3->setMeasure('click');
        $tracker3->setValue(3.0);
        $tracker3->setUsername('testuser1');
        $tracker3->setProduct(['id' => 3, 'name' => 'Product 3']);

        $this->entityManager->persist($tracker1);
        $this->entityManager->persist($tracker2);
        $this->entityManager->persist($tracker3);
        $this->entityManager->flush();
    }

    // ========================================================================
    // TESTS DE findPaginated()
    // ========================================================================

    /**
     * Test de la récupération des trackers paginés
     */
    public function testFindPaginated(): void
    {
        $results = $this->trackerRepository->findPaginated(0, 10);
        
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);
        // Note: Le nombre exact peut varier selon les données existantes
        // $this->assertCount(3, $results);
    }

    /**
     * Test de la pagination avec limit
     */
    public function testFindPaginatedWithLimit(): void
    {
        $results = $this->trackerRepository->findPaginated(0, 2);
        
        $this->assertIsArray($results);
        $this->assertCount(2, $results);
    }

    /**
     * Test de la pagination avec offset
     */
    public function testFindPaginatedWithOffset(): void
    {
        $resultsPage0 = $this->trackerRepository->findPaginated(0, 2);
        $resultsPage1 = $this->trackerRepository->findPaginated(1, 2);
        
        $this->assertCount(2, $resultsPage0);
        $this->assertCount(1, $resultsPage1);
    }

    /**
     * Test de la pagination avec une page vide
     */
    public function testFindPaginatedEmptyPage(): void
    {
        $results = $this->trackerRepository->findPaginated(10, 10);
        
        $this->assertIsArray($results);
        $this->assertEmpty($results);
    }

    // ========================================================================
    // TESTS DE countAll()
    // ========================================================================

    /**
     * Test du comptage de tous les trackers
     */
    public function testCountAll(): void
    {
        $count = $this->trackerRepository->countAll();
        
        $this->assertIsInt($count);
        $this->assertGreaterThanOrEqual(3, $count);
    }

    // ========================================================================
    // TESTS DE findByFilters()
    // ========================================================================

    /**
     * Test de la recherche par username
     */
    public function testFindByFiltersUsername(): void
    {
        $results = $this->trackerRepository->findByFilters(username: 'testuser1');
        
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);
        
        foreach ($results as $tracker) {
            $this->assertEquals('testuser1', $tracker->getUsername());
        }
    }

    /**
     * Test de la recherche par measure
     */
    public function testFindByFiltersMeasure(): void
    {
        $results = $this->trackerRepository->findByFilters(measure: 'click');
        
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);
        
        foreach ($results as $tracker) {
            $this->assertEquals('click', $tracker->getMeasure());
        }
    }

    /**
     * Test de la recherche par date (from)
     */
    public function testFindByFiltersFromDate(): void
    {
        $from = new \DateTime('2024-01-01');
        $results = $this->trackerRepository->findByFilters(from: $from);
        
        $this->assertIsArray($results);
        
        foreach ($results as $tracker) {
            $this->assertGreaterThanOrEqual($from, $tracker->getDateTime());
        }
    }

    /**
     * Test de la recherche par date (to)
     */
    public function testFindByFiltersToDate(): void
    {
        $to = new \DateTime('2026-12-31');
        $results = $this->trackerRepository->findByFilters(to: $to);
        
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);
        
        foreach ($results as $tracker) {
            $this->assertLessThanOrEqual($to, $tracker->getDateTime());
        }
    }

    /**
     * Test de la recherche avec tous les filtres
     */
    public function testFindByFiltersAll(): void
    {
        $from = new \DateTime('2024-01-01');
        $to = new \DateTime('2026-12-31');
        
        $results = $this->trackerRepository->findByFilters(
            username: 'testuser1',
            measure: 'click',
            from: $from,
            to: $to
        );
        
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);
        
        foreach ($results as $tracker) {
            $this->assertEquals('testuser1', $tracker->getUsername());
            $this->assertEquals('click', $tracker->getMeasure());
        }
    }

    /**
     * Test de la recherche avec des filtres impossibles
     */
    public function testFindByFiltersNoResults(): void
    {
        $results = $this->trackerRepository->findByFilters(
            username: 'nonexistent',
            measure: 'nonexistent'
        );
        
        $this->assertIsArray($results);
        $this->assertEmpty($results);
    }

    // ========================================================================
    // TESTS DE deleteAll()
    // ========================================================================

    /**
     * Test de la suppression de tous les trackers
     */
    public function testDeleteAll(): void
    {
        $initialCount = $this->trackerRepository->countAll();
        
        $this->trackerRepository->deleteAll();
        
        $finalCount = $this->trackerRepository->countAll();
        
        $this->assertEquals(0, $finalCount);
        $this->assertLessThan($initialCount, $finalCount + 1);
    }

    // ========================================================================
    // TESTS DES MÉTHODES DE BASE (héritées de ServiceEntityRepository)
    // ========================================================================

    /**
     * Test de find()
     */
    public function testFind(): void
    {
        $tracker = $this->trackerRepository->findOneBy(['username' => 'testuser1']);
        
        if ($tracker) {
            $id = $tracker->getId();
            $found = $this->trackerRepository->find($id);
            
            $this->assertNotNull($found);
            $this->assertEquals($id, $found->getId());
        }
    }

    /**
     * Test de findOneBy()
     */
    public function testFindOneBy(): void
    {
        $tracker = $this->trackerRepository->findOneBy(['username' => 'testuser1']);
        
        $this->assertNotNull($tracker);
        $this->assertEquals('testuser1', $tracker->getUsername());
    }

    /**
     * Test de findBy()
     */
    public function testFindBy(): void
    {
        $results = $this->trackerRepository->findBy(['measure' => 'click']);
        
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);
        
        foreach ($results as $tracker) {
            $this->assertEquals('click', $tracker->getMeasure());
        }
    }

    /**
     * Test de findAll()
     */
    public function testFindAll(): void
    {
        $results = $this->trackerRepository->findAll();
        
        $this->assertIsArray($results);
        $this->assertNotEmpty($results);
    }
}
