<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Service;

use App\Entity\Product;
use App\Service\Config\AppConfigService;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Service dedicated to ranking calculation and management.
 * Handles the algorithm for updating product rankings based on tracker scores.
 */
class RankingService
{
    private EntityManagerInterface $em;
    private ProductRepository $productRepository;
    private AppConfigService $appConfig;
    
    public function __construct(
        EntityManagerInterface $em,
        ProductRepository $productRepository,
        AppConfigService $appConfig,
    ) {
        $this->em = $em;
        $this->productRepository = $productRepository;
        $this->appConfig = $appConfig;
    }

    /**
     * Calculate scores from tracker data.
     * 
     * @param array $trackerLines Lines from tracker.json.log
     * @param array $config Configuration containing weights and max values
     * @return array Array of scores indexed by productId
     */
    public function calculateScores(array $trackerLines, array $config): array
    {
        $scores = [];
        $totalScores = 0;

        foreach ($trackerLines as $line) {
            $entry = json_decode($line, true);
            if (!$entry || !isset($entry['product']['id'], $entry['mesure'], $entry['value'])) {
                continue;
            }

            $productId = $entry['product']['id'];
            $mesure = $entry['mesure'];
            $value = $entry['value'];

            if (!isset($config[$mesure]['weight'])) {
                continue;
            }

            $weight = $config[$mesure]['weight'];
            $max = $config[$mesure]['max'] ?? null;

            if ($mesure === 'time' && $max !== null) {
                $value = min($value, $max);
            }

            $score = $value * $weight;
            $totalScores = $totalScores + $score;

            $scores[$productId] = ($scores[$productId] ?? 0) + $score;
        }

        return [
            'scores' => $scores,
            'totalScores' => $totalScores,
        ];
    }

    /**
     * Calculate relative scores from raw scores.
     * 
     * @param array $scores Array of scores indexed by productId
     * @param float $totalScores Total of all scores
     * @return array Array of relative scores indexed by productId
     */
    public function calculateRelativeScores(array $scores, float $totalScores): array
    {
        if ($totalScores == 0) {
            return [];
        }

        $relativeScores = [];
        foreach ($scores as $productId => $score) {
            $relativeScores[$productId] = $score / $totalScores;
        }

        return $relativeScores;
    }

    /**
     * Get total ranking from all products.
     * 
     * @return array Array with 'totalRanking' and 'nbProducts'
     */
    public function getTotalRanking(): array
    {
        $allProducts = $this->productRepository->findAll();
        $totalRanking = 0;
        $nbProducts = 0;

        foreach ($allProducts as $product) {
            $current = $product->getRanking() ?? 0;
            $totalRanking = $totalRanking + $current;
            $nbProducts++;
        }

        return [
            'totalRanking' => $totalRanking,
            'nbProducts' => $nbProducts,
        ];
    }

    /**
     * Calculate new ranks for all products.
     * 
     * @param array $allProducts Array of Product entities
     * @param array $scores Array of scores indexed by productId
     * @param float $totalRanking Total of all current rankings
     * @param int $nbProducts Number of products
     * @return array Array with 'newRanks', 'evols', and 'totalEvol'
     */
    public function calculateNewRanks(array $allProducts, array $scores, float $totalRanking, int $nbProducts): array
    {
        // Handle edge case: totalRanking = 0 (avoid division by zero)
        if ($totalRanking == 0) {
            $newRanks = [];
            $evols = [];
            $totalEvol = 0;
            
            foreach ($allProducts as $product) {
                $newRanks[$product->getId()] = 0;
                $evols[$product->getId()] = 0;
            }
            
            return [
                'newRanks' => $newRanks,
                'evols' => $evols,
                'totalEvol' => $totalEvol,
            ];
        }

        $relativeRanks = [];
        $newRanks = [];
        $evols = [];
        $totalEvol = 0;

        // Calculate new ranks for products with scores
        foreach ($allProducts as $product) {
            $relativeRanks[$product->getId()] = $product->getRanking() / $totalRanking;
            $score = $scores[$product->getId()] ?? 0;
            $newRank = $product->getRanking() + ($score / $totalRanking);
            if ($newRank > 5) {
                $newRank = 5;
            }
            $newRanks[$product->getId()] = $newRank;
            $evols[$product->getId()] = $newRank - $product->getRanking();
            $totalEvol = $totalEvol + $newRanks[$product->getId()] - $product->getRanking();
        }

        // Distribute negative evolution to products with no score
        $nbScores = count(array_filter($scores, function($score) { return $score > 0; }));
        
        // Handle edge case: nbScores = 0 (avoid division by zero)
        if ($nbScores == 0) {
            return [
                'newRanks' => $newRanks,
                'evols' => $evols,
                'totalEvol' => $totalEvol,
            ];
        }

        foreach ($allProducts as $product) {
            $minusEvol = $totalEvol / ($nbProducts / $nbScores);
            if ($evols[$product->getId()] == 0) {
                $evols[$product->getId()] = 0 - $minusEvol;
            }
        }

        return [
            'newRanks' => $newRanks,
            'evols' => $evols,
            'totalEvol' => $totalEvol,
        ];
    }

    /**
     * Update product rankings in database.
     * 
     * @param array $evols Array of ranking evolutions indexed by productId
     * @return array Array of updated products with details
     */
    public function updateProductRankings(array $evols): array
    {
        $updated = [];

        foreach ($evols as $productId => $evol) {
            $product = $this->productRepository->find($productId);
            if (!$product) {
                continue;
            }
            $current = $product->getRanking() ?? 0;
            $newScore = $current + $evol;
            $product->setRanking($newScore);
            $updated[] = [
                'id' => $productId,
                'previous' => $current,
                'evol' => $evol,
                'new' => $newScore,
            ];
        }

        $this->em->flush();

        return $updated;
    }

    /**
     * Process ranking update from tracker entities in database.
     * 
     * @param array $config Configuration containing weights and max values
     * @return array Result with message and updated products, or error
     */
    public function processRankingUpdateFromDatabase(array $config): array
    {
        // Get tracker entities from database
        $trackers = $this->em->getRepository(\App\Entity\Tracker::class)->findAll();
        
        if (empty($trackers)) {
            return [
                'message' => 'Aucune donnée de suivi à traiter.',
                'products' => null,
            ];
        }

        // Convert trackers to array format expected by calculateScores
        $trackerLines = [];
        foreach ($trackers as $tracker) {
            $trackerLines[] = json_encode([
                'date-time' => $tracker->getDateTime()->format('Y-m-d H:i:s'),
                'page' => $tracker->getPage(),
                'bouton' => $tracker->getButton(),
                'product' => $tracker->getProduct(),
                'mesure' => $tracker->getMeasure(),
                'value' => $tracker->getValue(),
                'username' => $tracker->getUsername(),
            ]);
        }

        // Calculate scores
        $scoreData = $this->calculateScores($trackerLines, $config);
        $scores = $scoreData['scores'];
        $totalScores = $scoreData['totalScores'];

        // No scores to process
        if ($totalScores == 0) {
            return [
                'message' => 'Aucune mise à jour à effectuer',
                'products' => null,
            ];
        }

        // Calculate relative scores
        $relativeScores = $this->calculateRelativeScores($scores, $totalScores);
        $nbScores = count(array_filter($scores, function($score) { return $score > 0; }));

        // Get total ranking from database
        $rankingData = $this->getTotalRanking();
        $totalRanking = $rankingData['totalRanking'];
        $nbProducts = $rankingData['nbProducts'];

        // Get all products
        $allProducts = $this->productRepository->findAll();

        // Calculate new ranks
        $rankData = $this->calculateNewRanks($allProducts, $scores, $totalRanking, $nbProducts);
        $newRanks = $rankData['newRanks'];
        $evols = $rankData['evols'];

        // Update products
        $updated = $this->updateProductRankings($evols);

        // Clear tracker entities
        $this->clearTrackerData();

        return [
            'message' => 'Classement mis à jour',
            'products' => $updated,
        ];
    }

    /**
     * Clear all tracker data after processing.
     */
    private function clearTrackerData(): void
    {
        $this->em->getRepository(\App\Entity\Tracker::class)->deleteAll();
    }

    /**
     * Process ranking update from legacy tracker file (for backward compatibility).
     * 
     * @param string $trackerPath Path to tracker.json.log file
     * @param string|null $configPath Path to config.json file (kept for backward compatibility, but uses AppConfigService)
     * @return array Result with message and updated products, or error
     */
    public function processRankingUpdate(string $trackerPath, ?string $configPath = null): array
    {
        // Check if tracker file exists
        if (!file_exists($trackerPath)) {
            return [
                'error' => 'Fichier tracker.json.log introuvable.',
                'products' => null,
            ];
        }

        // Use AppConfigService to get tracking configuration
        $config = [
            'seek' => $this->appConfig->getSeekConfig(),
            'time' => $this->appConfig->getTimeConfig(),
            'click' => $this->appConfig->getClickConfig(),
            'open' => $this->appConfig->getOpenConfig(),
        ];
        
        // Get tracker lines
        $trackerLines = file($trackerPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        if (empty($trackerLines)) {
            return [
                'message' => 'Aucune donnée de suivi à traiter.',
                'products' => null,
            ];
        }

        // Calculate scores
        $scoreData = $this->calculateScores($trackerLines, $config);
        $scores = $scoreData['scores'];
        $totalScores = $scoreData['totalScores'];

        // No scores to process
        if ($totalScores == 0) {
            return [
                'message' => 'Aucune mise à jour à effectuer',
                'products' => null,
            ];
        }

        // Calculate relative scores
        $relativeScores = $this->calculateRelativeScores($scores, $totalScores);
        $nbScores = count(array_filter($scores, function($score) { return $score > 0; }));

        // Get total ranking from database
        $rankingData = $this->getTotalRanking();
        $totalRanking = $rankingData['totalRanking'];
        $nbProducts = $rankingData['nbProducts'];

        // Get all products
        $allProducts = $this->productRepository->findAll();

        // Calculate new ranks
        $rankData = $this->calculateNewRanks($allProducts, $scores, $totalRanking, $nbProducts);
        $newRanks = $rankData['newRanks'];
        $evols = $rankData['evols'];

        // Update products
        $updated = $this->updateProductRankings($evols);

        // Clear tracker file
        file_put_contents($trackerPath, '');

        return [
            'message' => 'Classement mis à jour',
            'products' => $updated,
        ];
    }
}
