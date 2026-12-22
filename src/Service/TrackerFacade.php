<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Service;

use App\Repository\TrackerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Facade service for tracker operations.
 * Provides a unified interface for tracking operations across the application.
 */
class TrackerFacade
{
    public function __construct(
        private MessageBusInterface $messageBus,
        private TrackerRepository $trackerRepository,
        private EntityManagerInterface $em
    ) {
    }

    /**
     * Track a user event asynchronously.
     * 
     * @param array $data Event data to track
     * @return void
     */
    public function trackEvent(array $data): void
    {
        $this->messageBus->dispatch(new \App\Message\TrackEventMessage($data));
    }

    /**
     * Get paginated tracker data.
     * 
     * @param int $page Page number (starting from 0)
     * @param int $limit Number of items per page
     * @return array Paginated results
     */
    public function getTrackers(int $page = 0, int $limit = 50): array
    {
        $trackers = $this->trackerRepository->findPaginated($page, $limit);
        $total = $this->trackerRepository->countAll();

        $formattedTrackers = [];
        foreach ($trackers as $tracker) {
            $formattedTrackers[] = [
                'id' => $tracker->getId(),
                'dateTime' => $tracker->getDateTime()->format('Y-m-d H:i:s'),
                'page' => $tracker->getPage(),
                'button' => $tracker->getButton(),
                'product' => $tracker->getProduct(),
                'measure' => $tracker->getMeasure(),
                'value' => $tracker->getValue(),
                'username' => $tracker->getUsername(),
            ];
        }

        return [
            'data' => $formattedTrackers,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'totalPages' => (int) ceil($total / $limit),
            ]
        ];
    }

    /**
     * Get a single tracker by ID.
     * 
     * @param int $id Tracker ID
     * @return array|null Tracker data or null if not found
     */
    public function getTrackerById(int $id): ?array
    {
        $tracker = $this->trackerRepository->find($id);
        
        if (!$tracker) {
            return null;
        }

        return [
            'id' => $tracker->getId(),
            'dateTime' => $tracker->getDateTime()->format('Y-m-d H:i:s'),
            'page' => $tracker->getPage(),
            'button' => $tracker->getButton(),
            'product' => $tracker->getProduct(),
            'measure' => $tracker->getMeasure(),
            'value' => $tracker->getValue(),
            'username' => $tracker->getUsername(),
        ];
    }

    /**
     * Clear all tracker data.
     * 
     * @return int Number of deleted items
     */
    public function clearAllTrackers(): int
    {
        $count = $this->trackerRepository->countAll();
        $this->trackerRepository->deleteAll();
        return $count;
    }

    /**
     * Process ranking update from tracker data in database.
     * 
     * @param array $config Configuration for ranking calculation
     * @return array Result with message and updated products
     */
    public function updateRankings(array $config): array
    {
        // Use RankingService internally
        $productRepository = $this->em->getRepository(\App\Entity\Product::class);
        $rankingService = new \App\Service\RankingService($this->em, $productRepository);
        return $rankingService->processRankingUpdateFromDatabase($config);
    }
}
