<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use App\Entity\Product;
use App\Service\Config\AppConfigService;
use App\Service\Config\TunnelConfigService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CreateProductController extends AbstractController
{
    public function __construct(
        private TunnelConfigService $tunnelConfig,
        private AppConfigService $appConfig,
    ) {
    }

    #[Route('/product/create', name: 'app_create_product')]
    public function index(): Response
    {
        // Utilisation du service TunnelConfig
        $tunnelConfig = $this->tunnelConfig->getConfig();
        $introSteps = $tunnelConfig->getAllSteps();

        return $this->render('create_product/index.html.twig', [
            'introSteps' => $introSteps,
            'superproducerMail' => $_ENV['SUPERPRODUCER_MAIL'] ?? null,
            'urbanplannerMail' => $_ENV['URBANPLANNER_MAIL'] ?? null,
        ]);
    }

    #[Route('/product/create/submit', name: 'app_create_product_submit', methods: ['POST'])]
    public function submit(Request $request, EntityManagerInterface $em): JsonResponse
    {
        // Utilisation du service AppConfig
        $firstranking = $this->appConfig->getCreateProductVersion();
        $product = new Product();
        $data = json_decode($request->getContent(), true);
        $product->setNature($data['selectedValue'] ?? null);
        $product->setDomaine($data['domainValue'] ?? null);
        $product->setTags($data['selectedTags'] ?? []);
        $product->setConcepts($data['selectedConcepts'] ?? []);
        $product->setOther($data['selectedUsecases'] ?? []);
        $stepTextInputs = $data['stepTextInputs'] ?? [];
        $productScreenURLs = [];
        if (isset($stepTextInputs['step_12'])) {
            $productScreenURLs = array_map('trim', explode(';', $stepTextInputs['step_12']));
        }
        $product->setProductScreenURL($productScreenURLs);
        $product->setProductName($stepTextInputs['step_13'] ?? null);
        $product->setProductDescription($stepTextInputs['step_14'] ?? null);
        $product->setProductInstructions($stepTextInputs['step_16'] ?? null);
        $product->setProductTermsofuse($stepTextInputs['step_18'] ?? null);
        $product->setUrl($stepTextInputs['step_17'] ?? null);
        $product->setValide(true);
        $product->setRanking(4);

        $em->persist($product);
        $em->flush();

        return $this->json([
            'redirect' => $this->generateUrl('app_accueil'),
        ]);
    }
}
