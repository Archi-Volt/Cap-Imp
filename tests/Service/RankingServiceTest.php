<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Service;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\Config\AppConfigService;
use App\Service\RankingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class RankingServiceTest extends KernelTestCase
{
    private RankingService $rankingService;
    private EntityManagerInterface $em;
    private ProductRepository $productRepository;
    private AppConfigService $appConfig;

    protected function setUp(): void
    {
        self::bootKernel();
        
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->productRepository = $this->createMock(ProductRepository::class);
        $this->appConfig = self::getContainer()->get(AppConfigService::class);
        
        $this->rankingService = new RankingService($this->em, $this->productRepository, $this->appConfig);
    }

    // ========================================================================
    // Tests for calculateScores
    // ========================================================================

    public function testCalculateScoresWithValidData(): void
    {
        $trackerLines = [
            '{"product":{"id":1},"mesure":"click","value":5,"username":"test"}',
            '{"product":{"id":1},"mesure":"open","value":3,"username":"test"}',
            '{"product":{"id":2},"mesure":"click","value":2,"username":"test"}',
        ];
        
        $config = [
            'click' => ['weight' => 2.0, 'max' => null],
            'open' => ['weight' => 1.5, 'max' => null],
            'time' => ['weight' => 0.5, 'max' => 10],
        ];

        $result = $this->rankingService->calculateScores($trackerLines, $config);

        // Product 1: 5*2 + 3*1.5 = 10 + 4.5 = 14.5
        // Product 2: 2*2 = 4
        // Total: 14.5 + 4 = 18.5
        $this->assertEquals(18.5, $result['totalScores']);
        $this->assertEquals(14.5, $result['scores'][1]);
        $this->assertEquals(4.0, $result['scores'][2]);
    }

    public function testCalculateScoresWithInvalidJson(): void
    {
        $trackerLines = [
            'invalid json',
            '{"product":{"id":1},"mesure":"click","value":5}',
        ];
        
        $config = [
            'click' => ['weight' => 2.0, 'max' => null],
        ];

        $result = $this->rankingService->calculateScores($trackerLines, $config);

        $this->assertEquals(10.0, $result['totalScores']);
        $this->assertEquals(10.0, $result['scores'][1]);
    }

    public function testCalculateScoresWithMissingConfigWeight(): void
    {
        $trackerLines = [
            '{"product":{"id":1},"mesure":"unknown","value":5}',
        ];
        
        $config = [
            'click' => ['weight' => 2.0, 'max' => null],
        ];

        $result = $this->rankingService->calculateScores($trackerLines, $config);

        $this->assertEquals(0, $result['totalScores']);
        $this->assertEmpty($result['scores']);
    }

    public function testCalculateScoresWithTimeMaxCap(): void
    {
        $trackerLines = [
            '{"product":{"id":1},"mesure":"time","value":15}',
        ];
        
        $config = [
            'time' => ['weight' => 1.0, 'max' => 10],
        ];

        $result = $this->rankingService->calculateScores($trackerLines, $config);

        // Value should be capped at 10
        $this->assertEquals(10.0, $result['totalScores']);
        $this->assertEquals(10.0, $result['scores'][1]);
    }

    // ========================================================================
    // Tests for calculateRelativeScores
    // ========================================================================

    public function testCalculateRelativeScoresWithValidData(): void
    {
        $scores = [1 => 10, 2 => 20, 3 => 30];
        $totalScores = 60;

        $result = $this->rankingService->calculateRelativeScores($scores, $totalScores);

        $this->assertEquals(10/60, $result[1]);
        $this->assertEquals(20/60, $result[2]);
        $this->assertEquals(30/60, $result[3]);
    }

    public function testCalculateRelativeScoresWithZeroTotal(): void
    {
        $scores = [1 => 10, 2 => 20];
        $totalScores = 0;

        $result = $this->rankingService->calculateRelativeScores($scores, $totalScores);

        $this->assertEmpty($result);
    }

    // ========================================================================
    // Tests for getTotalRanking
    // ========================================================================

    public function testGetTotalRankingWithProducts(): void
    {
        $product1 = $this->createMock(Product::class);
        $product1->method('getRanking')->willReturn(3.0);
        
        $product2 = $this->createMock(Product::class);
        $product2->method('getRanking')->willReturn(5.0);
        
        $product3 = $this->createMock(Product::class);
        $product3->method('getRanking')->willReturn(null); // Should be treated as 0

        $this->productRepository->method('findAll')->willReturn([$product1, $product2, $product3]);

        $result = $this->rankingService->getTotalRanking();

        $this->assertEquals(8.0, $result['totalRanking']);
        $this->assertEquals(3, $result['nbProducts']);
    }

    public function testGetTotalRankingWithNullRanking(): void
    {
        $product = $this->createMock(Product::class);
        $product->method('getRanking')->willReturn(null);

        $this->productRepository->method('findAll')->willReturn([$product]);

        $result = $this->rankingService->getTotalRanking();

        $this->assertEquals(0.0, $result['totalRanking']);
        $this->assertEquals(1, $result['nbProducts']);
    }

    public function testGetTotalRankingWithEmptyProducts(): void
    {
        $this->productRepository->method('findAll')->willReturn([]);

        $result = $this->rankingService->getTotalRanking();

        $this->assertEquals(0.0, $result['totalRanking']);
        $this->assertEquals(0, $result['nbProducts']);
    }

    // ========================================================================
    // Tests for calculateNewRanks - Edge cases
    // ========================================================================

    public function testCalculateNewRanksWithZeroTotalRanking(): void
    {
        $product1 = $this->createMock(Product::class);
        $product1->method('getId')->willReturn(1);
        $product1->method('getRanking')->willReturn(0.0);

        $product2 = $this->createMock(Product::class);
        $product2->method('getId')->willReturn(2);
        $product2->method('getRanking')->willReturn(0.0);

        $allProducts = [$product1, $product2];
        $scores = [1 => 5, 2 => 5];

        $result = $this->rankingService->calculateNewRanks($allProducts, $scores, 0.0, 2);

        // With totalRanking = 0, all evols should be 0
        $this->assertEquals(0.0, $result['newRanks'][1]);
        $this->assertEquals(0.0, $result['newRanks'][2]);
        $this->assertEquals(0.0, $result['evols'][1]);
        $this->assertEquals(0.0, $result['evols'][2]);
        $this->assertEquals(0.0, $result['totalEvol']);
    }

    public function testCalculateNewRanksWithZeroNbScores(): void
    {
        $product1 = $this->createMock(Product::class);
        $product1->method('getId')->willReturn(1);
        $product1->method('getRanking')->willReturn(3.0);

        $product2 = $this->createMock(Product::class);
        $product2->method('getId')->willReturn(2);
        $product2->method('getRanking')->willReturn(4.0);

        $allProducts = [$product1, $product2];
        $scores = []; // No scores

        $result = $this->rankingService->calculateNewRanks($allProducts, $scores, 10.0, 2);

        // With nbScores = 0, no division by zero should occur
        $this->assertArrayHasKey('newRanks', $result);
        $this->assertArrayHasKey('evols', $result);
        $this->assertArrayHasKey('totalEvol', $result);
    }

    public function testCalculateNewRanksWithValidData(): void
    {
        $product1 = $this->createMock(Product::class);
        $product1->method('getId')->willReturn(1);
        $product1->method('getRanking')->willReturn(3.0);

        $product2 = $this->createMock(Product::class);
        $product2->method('getId')->willReturn(2);
        $product2->method('getRanking')->willReturn(5.0);

        $allProducts = [$product1, $product2];
        $scores = [1 => 10, 2 => 5];

        $result = $this->rankingService->calculateNewRanks($allProducts, $scores, 10.0, 2);

        // Verify new ranks are calculated
        $this->assertArrayHasKey(1, $result['newRanks']);
        $this->assertArrayHasKey(2, $result['newRanks']);
        $this->assertArrayHasKey(1, $result['evols']);
        $this->assertArrayHasKey(2, $result['evols']);
    }

    public function testCalculateNewRanksCapAtFive(): void
    {
        $product1 = $this->createMock(Product::class);
        $product1->method('getId')->willReturn(1);
        $product1->method('getRanking')->willReturn(4.5);

        $allProducts = [$product1];
        $scores = [1 => 10];

        $result = $this->rankingService->calculateNewRanks($allProducts, $scores, 5.0, 1);

        // Ranking should be capped at 5
        $this->assertLessThanOrEqual(5.0, $result['newRanks'][1]);
    }

    // ========================================================================
    // Tests for updateProductRankings
    // ========================================================================

    public function testUpdateProductRankings(): void
    {
        $product1 = $this->createMock(Product::class);
        $product1->method('getRanking')->willReturn(3.0);
        $product1->method('setRanking')->willReturnSelf();

        $product2 = $this->createMock(Product::class);
        $product2->method('getRanking')->willReturn(4.0);
        $product2->method('setRanking')->willReturnSelf();

        $this->productRepository->method('find')->willReturnCallback(function($id) use ($product1, $product2) {
            return $id === 1 ? $product1 : $product2;
        });

        $evols = [1 => 1.0, 2 => -0.5];

        $this->em->expects($this->once())->method('flush');

        $result = $this->rankingService->updateProductRankings($evols);

        $this->assertCount(2, $result);
        $this->assertEquals(4.0, $result[0]['new']);
        $this->assertEquals(3.5, $result[1]['new']);
    }

    public function testUpdateProductRankingsWithMissingProduct(): void
    {
        $product1 = $this->createMock(Product::class);
        $product1->method('getRanking')->willReturn(3.0);
        $product1->method('setRanking')->willReturnSelf();

        $this->productRepository->method('find')->willReturnCallback(function($id) use ($product1) {
            return $id === 1 ? $product1 : null;
        });

        $evols = [1 => 1.0, 2 => -0.5, 3 => 0.5];

        $this->em->expects($this->once())->method('flush');

        $result = $this->rankingService->updateProductRankings($evols);

        // Only product 1 should be updated
        $this->assertCount(1, $result);
        $this->assertEquals(1, $result[0]['id']);
    }

    // ========================================================================
    // Tests for processRankingUpdate
    // ========================================================================

    public function testProcessRankingUpdateWithMissingFiles(): void
    {
        $result = $this->rankingService->processRankingUpdate('/invalid/path1', '/invalid/path2');

        $this->assertArrayHasKey('error', $result);
        $this->assertNull($result['products']);
    }

    public function testProcessRankingUpdateWithEmptyTracker(): void
    {
        // Create temporary files
        $tempTracker = tempnam(sys_get_temp_dir(), 'tracker');
        $tempConfig = tempnam(sys_get_temp_dir(), 'config');
        
        file_put_contents($tempTracker, '');
        file_put_contents($tempConfig, '{}');

        $result = $this->rankingService->processRankingUpdate($tempTracker, $tempConfig);

        $this->assertEquals('Aucune donnée de suivi à traiter.', $result['message']);
        $this->assertNull($result['products']);

        // Clean up
        unlink($tempTracker);
        unlink($tempConfig);
    }

    public function testProcessRankingUpdateWithZeroTotalScores(): void
    {
        // Create temporary files
        $tempTracker = tempnam(sys_get_temp_dir(), 'tracker');
        $tempConfig = tempnam(sys_get_temp_dir(), 'config');
        
        file_put_contents($tempTracker, '');
        file_put_contents($tempConfig, json_encode(['click' => ['weight' => 1.0]]));

        $result = $this->rankingService->processRankingUpdate($tempTracker, $tempConfig);

        // With empty tracker, returns "Aucune donnée de suivi à traiter."
        // With scores but totalScores=0, returns "Aucune mise à jour à effectuer"
        // Since tracker is empty, we get the first message
        $this->assertEquals('Aucune donnée de suivi à traiter.', $result['message']);
        $this->assertNull($result['products']);

        // Clean up
        unlink($tempTracker);
        unlink($tempConfig);
    }

    public function testProcessRankingUpdateWithValidData(): void
    {
        // Create temporary files with test data
        $tempTracker = tempnam(sys_get_temp_dir(), 'tracker');
        $tempConfig = tempnam(sys_get_temp_dir(), 'config');
        
        $trackerData = '{"product":{"id":1},"mesure":"click","value":5,"username":"test"}';
        file_put_contents($tempTracker, $trackerData);
        
        $configData = json_encode(['click' => ['weight' => 2.0]]);
        file_put_contents($tempConfig, $configData);

        // Mock repository to return a product
        $product = $this->createMock(Product::class);
        $product->method('getId')->willReturn(1);
        $product->method('getRanking')->willReturn(3.0);
        $product->method('setRanking')->willReturnSelf();

        $this->productRepository->method('findAll')->willReturn([$product]);
        $this->productRepository->method('find')->willReturn($product);
        $this->em->expects($this->once())->method('flush');

        $result = $this->rankingService->processRankingUpdate($tempTracker, $tempConfig);

        $this->assertEquals('Classement mis à jour', $result['message']);
        $this->assertNotNull($result['products']);

        // Clean up
        unlink($tempTracker);
        unlink($tempConfig);
    }
}
