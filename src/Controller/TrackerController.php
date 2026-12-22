<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use App\Service\TrackerFacade;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Controller for tracking usage analytics.
 * Provides paginated access to tracker data via TrackerFacade.
 */
class TrackerController extends AbstractController
{
    #[Route('/api/v1/tracker', name: 'api_tracker_list', methods: ['GET'])]
    public function list(Request $request, TrackerFacade $trackerFacade): JsonResponse
    {
        // Pagination parameters
        $page = (int) $request->query->get('page', 0);
        $limit = (int) $request->query->get('limit', 50);
        
        // Use facade to get paginated trackers
        $result = $trackerFacade->getTrackers($page, $limit);
        
        return $this->json($result);
    }

    #[Route('/api/v1/tracker/{id}', name: 'api_tracker_show', methods: ['GET'])]
    public function show(int $id, TrackerFacade $trackerFacade): JsonResponse
    {
        $tracker = $trackerFacade->getTrackerById($id);
        
        if (!$tracker) {
            return $this->json(['error' => 'Tracker event not found'], 404);
        }
        
        return $this->json($tracker);
    }
}
