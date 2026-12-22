<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class ProductSearchController extends AbstractController
{
    #[Route('/api/v1/product', name: 'api_product_search', methods: ['GET'])]
    public function search(Request $request, EntityManagerInterface $em): JsonResponse
    {
        // filtre valide, domaine et nature
        // récupère le paramètre ?valide= et vérifie qu'il vaut "true" ou "false"
        $valide = $request->query->get('valide');
        if ($valide !== null && $valide !== "true" && $valide !== "false") {
            throw new BadRequestHttpException('Parameter valide must be true or false');
        }
        // gère si c'est écrit "domain" ou "domaine"
        $domaine = $request->query->get('domain') ?? $request->query->get('domaine');
        $nature = $request->query->get('nature');

        // par défaut : 0 — chaîne vide traitée comme valeur par défaut
        $rawPage = $request->query->get('page', '0');
        if ($rawPage === '') $rawPage = '0';
        if (!ctype_digit($rawPage)) {
            throw new BadRequestHttpException('Parameter page must be a positive integer');
        }
        $page = (int)$rawPage;

        //  par défaut : 50 — maximum 50
        $rawLimit = $request->query->get('limit', '50');
        if ($rawLimit === '') $rawLimit = '50';
        if (!ctype_digit($rawLimit)) {
            throw new BadRequestHttpException('Parameter limit must be an integer');
        }

        $limit = (int)$rawLimit;
        if ($limit > 50) {
            throw new BadRequestHttpException('Parameter limit must not exceed 50');
        }

        // récupération des produits
        // applique les filtres et la pagination à partir le repository
        $products = $em->getRepository(Product::class)->findByFiltres($valide, $domaine, $nature, $page, $limit);

        $listProducts = [];
        foreach ($products as $product) {
            $listProducts[] = [
                'id' => $product->getId(),
                'productName' => $product->getProductName(),
                'productDescription' => $product->getProductDescription(),
                'productScreenUrl' => $product->getProductScreenURL(), // tableau (JSON)
                'productInstructions' => $product->getProductInstructions(),
                'productTermsofuse' => $product->getProductTermsofuse(),
                'domaine' => $product->getDomaine(),
                'nature' => $product->getNature(),
                'valide' => $product->isValide(),
                'url' => $product->getUrl(),
                'tags' => $product->getTags(), // tableau (JSON)
                'ranking' => $product->getRanking(),
                'concepts' => $product->getConcepts(), // tableau (JSON)
                'other' => $product->getOther(), // dictionnaire clé/valeur
            ];
        }
        // retourne la liste en JSON avec le code 200
        return $this->json($listProducts, Response::HTTP_OK);
    }
}
