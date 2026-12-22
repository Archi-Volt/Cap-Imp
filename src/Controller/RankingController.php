<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use App\Service\RankingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class RankingController extends AbstractController
{
    #[Route('/api/v1/tracker/rank', name: 'app_product_rank', methods: ['POST'])]
    public function rank(Request $request, RankingService $rankingService): JsonResponse
    {
        $user = $this->getUser();
        if (!$user || !in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            return $this->json(['error' => 'Unauthorized'], 403);
        }

        $trackerPath = $this->getParameter('kernel.project_dir').'/var/log/tracker.json.log';

        if (!file_exists($trackerPath)) {
            return $this->json(['error' => 'Fichier tracker.json.log introuvable.'], 400);
        }

        // Use RankingService to process from file
        $result = $rankingService->processRankingUpdate($trackerPath);

        // Check for error
        if (isset($result['error'])) {
            return $this->json($result, 400);
        }

        return $this->json($result);
    }
}
