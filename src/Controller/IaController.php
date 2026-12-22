<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IaController extends AbstractController
{
    #[Route('/ia', name: 'ia_index')]
    public function index(): Response
    {
        $iaServerUrl = $this->getParameter('ia_server_url');

        return $this->render('ia/index.html.twig', [
            'ia_server_url' => $iaServerUrl,
        ]);
    }
}