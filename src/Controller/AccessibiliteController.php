<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccessibiliteController extends AbstractController
{
    #[Route('/accessibilite', name: 'app_accessibilite')]
    public function index(): Response
    {
        return $this->render('accessibilite/index.html.twig');
    }
}
