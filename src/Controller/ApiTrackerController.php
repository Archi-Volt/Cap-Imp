<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class ApiTrackerController extends AbstractController
{
    #[Route('/api/v1/tracker/get', name: 'api_tracker', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        if (!in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            return $this->json(['error' => 'Forbidden'], 403);
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/var/log/tracker.json.log';

        if (!file_exists($filePath)) {
            return $this->json(['error' => 'File not found'], 404);
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $data = array_map(function ($line) {
            return json_decode($line, true);
        }, $lines);

        return $this->json([
            'data' => $data,
            'user' => $user->getUserIdentifier(),
            'roles' => $user->getRoles()
        ]);
    }

    #[Route('/api/v1/tracker/clear', name: 'api_tracker_clear', methods: ['POST'])]
    public function clear(): JsonResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Unauthorized'], 401);
        }

        if (!in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            return $this->json(['error' => 'Forbidden'], 403);
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/var/log/tracker.json.log';

        $result = file_put_contents($filePath, '');

        if ($result === false) {
            return $this->json(['error' => 'Failed to clear file'], 500);
        }

        return $this->json([
            'success' => true,
            'message' => 'File cleared.',
            'bytes_written' => $result,
            'user' => $user->getUserIdentifier(),
            'roles' => $user->getRoles()
        ]);
    }
}
