<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

class DocController extends AbstractController
{
    #[Route('/docs', name: 'app_docs')]
    public function index(): Response
    {
        return $this->render('docs/index.html.twig');
    }
}
