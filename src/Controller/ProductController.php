<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use App\Entity\Product;
use App\Service\Config\AppConfigService;
use App\Service\Config\RegistreConfigService;
use App\Service\Config\TunnelConfigService;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use function Doctrine\ORM\QueryBuilder;

final class ProductController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(
        EntityManagerInterface $entityManager,
        private AppConfigService $appConfig,
        private TunnelConfigService $tunnelConfig,
        private RegistreConfigService $registreConfig,
    ) {
        $this->entityManager = $entityManager;
    }

    #[Route('/product', name: 'app_product')]
    public function list(Request $request): Response
    {
        $rankingMax = 0;
        $productRepository = $this->entityManager->getRepository(Product::class);

        $ids = $request->query->get('ids');
        if ($ids) {
            $idsArray = array_filter(array_map('intval', explode(',', $ids)));
            $productList = $productRepository->findBy(['id' => $idsArray]);
        } else {
            $productList = $productRepository->findAll();
        }

        // Trier la liste des produits par ranking décroissant UST002 EXF02
        usort($productList, function ($a, $b) {
            return $b->getRanking() <=> $a->getRanking();
        });

        $productScreens = [];

        foreach ($productList as $product) {
            $screenUrls = [];
            $rawScreens = $product->getProductScreenURL();

            if (is_string($rawScreens)) {
                $decoded = json_decode($rawScreens, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $screenUrls = $decoded;
                }
            } elseif (is_array($rawScreens)) {
                $screenUrls = $rawScreens;
            }

            $productScreens[$product->getId()] = $screenUrls;
        }

        foreach ($productList as $product) {
            $ranking = $product->getRanking();
            if ($ranking > $rankingMax) {
                $rankingMax = $ranking;
            }
        }

        // Utilisation du service AppConfig pour récupérer le nombre de produits par page
        $productPerPage = $this->appConfig->getProductPerPage();

        // Utilisation du service TunnelConfig pour les filtres
        $step2 = $this->tunnelConfig->getStep(2);
        $step8 = $this->tunnelConfig->getStep(8);

        $natures = [];
        if ($step2) {
            if ($step2->button_1_title !== null) {
                $natures[$step2->button_1_title] = $step2->button_1_title;
            }
            if ($step2->button_2_title !== null) {
                $natures[$step2->button_2_title] = $step2->button_2_title;
            }
            if ($step2->button_3_title !== null) {
                $natures[$step2->button_3_title] = $step2->button_3_title;
            }
        }

        $domaines = [];
        if ($step8 && $step8->tags !== null && isset($step8->tags[0])) {
            $tagGroup = $step8->tags[0];
            for ($i = 1; $i <= 8; $i++) {
                $tagKey = "tag_{$i}";
                if (isset($tagGroup[$tagKey]['text'])) {
                    $domaines[$tagGroup[$tagKey]['text']] = $tagGroup[$tagKey]['text'];
                }
            }
        }

        // Récupérer les valeurs des filtres depuis la requête
        $rankingMin = $request->query->get('minimum-ranking');
        $nature = $request->query->get('nature');
        $domaine = $request->query->get('domaine');
        $valide = $request->query->get('valide');
        $libreService = $request->query->get('libreService');

        return $this->render('product/index.html.twig', [
            'productList' => $productList,
            'productScreens' => $productScreens,
            'rankingMax' => $rankingMax,
            'productPerPage' => $productPerPage,
            'natures' => $natures,
            'selectedNature' => $nature,
            'selectedRankingMin' => $rankingMin,
            'domaines' => $domaines,
            'selectedDomaine' => $domaine,
            'valide' => $valide,
            'libreService' => $libreService,
        ]);
    }

    #[Route('/product/tracker', name: 'track_Product', methods: ['POST'])]
    public function trackProduct(Request $request): JsonResponse
    {
        $productId = $request->request->get('productId');
        $productName = $request->request->get('productName');
        $mesure = $request->request->get('type');
        $buttonName = $request->request->get('buttonName');
        $value = 0;
        $username = $this->getUser() ? $this->getUser()->getUserIdentifier() : 'anonymous';

        if (!$productId || !$productName || !$mesure) {
            return new JsonResponse(['error' => 'Paramètres manquants'], 400);
        }

        if ($mesure == 'click' || $mesure == 'open' || $mesure == 'seek') {
            $value = 1;
        } else {
            if ($mesure == 'time') {
                $value = (int)$request->request->get('value');
            }
        }

        $filePath = $this->getParameter('kernel.project_dir') . '/var/log/tracker.json.log';

        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0777, true);
        }

        $data = [
            'date-time' => (new \DateTime())->format('Y-m-d H:i:s'),
            'page' => $this->getParameter('kernel.project_dir') . '/templates/product/index.html.twig',
            'bouton' => $buttonName,
            'product' => [
                'id' => $productId,
                'name' => $productName,
            ],
            'mesure' => $mesure,
            'value' => $value,
            'username' => $username
        ];

        file_put_contents($filePath, json_encode($data) . PHP_EOL, FILE_APPEND);

        return new JsonResponse([
            'status' => 'logged',
            'message' => 'Event tracked successfully'
        ]);
    }


    #[Route('/product/registre', name: 'app_registre_product', methods: ['GET', 'POST'])]
    public function registre(Request $request, EntityManagerInterface $em): Response
    {
        // Récupère le choix
        $type = $request->request->get('choice-registre');

        // Utilisation du service RegistreConfig
        $registre = $this->registreConfig->getRegistre($type);
        
        // Requête les produits
        $repo = $em->getRepository(Product::class);
        $produits = [];
        
        if ($registre) {
            $filtres = $registre->filtres;
            if (isset($filtres['nature'])) {
                $produits = $repo->findBy(['nature' => $filtres['nature']]);
            } elseif (isset($filtres['concepts'])) {
                $produits = $repo->findByConceptsRgpd($filtres['concepts']);
            }
        }

        return $this->render('registre_conformite/index.html.twig', [
            'config' => $registre?->toArray() ?? null,
            'produits' => $produits,
            'typeActuel' => $type,
            'tousLesRegistres' => $this->registreConfig->getConfig()->toArray()['registres'] ?? [],
        ]);
    }

    #[Route('/product/registre/export/{type}', name: 'app_registre_exportcsv')]
    public function exportCSV(string $type, EntityManagerInterface $em): Response
    {
        // Utilisation du service RegistreConfig
        $registre = $this->registreConfig->getRegistre($type);
        
        if (!$registre) {
            throw $this->createNotFoundException(sprintf('Registre "%s" non trouvé', $type));
        }

        // Récupère les colonnes
        $colonnes = $registre->colonnes;

        // fichier virtuel en mémoire RAM, ecriture + lecture
        $handle = fopen('php://memory', 'w+');
        fwrite($handle, "\xEF\xBB\xBF"); // BOM UTF-8 endodage

        // le fichier virtuel où écrire + un tableau PHP qui devient une ligne CSV
        // Écrit les colonnes
        $labels = [];
        foreach ($colonnes as $colonne) {
            $labels[] = $colonne->label;
        }
        fputcsv($handle, $labels, ';');
        
        $repo = $em->getRepository(Product::class);

        // Utilisation des filtres depuis le registre
        $filtres = $registre->filtres;
        if (isset($filtres['nature']) && $type === 'ia_act') {
            $produits = $repo->findBy(['nature' => $filtres['nature']]);
        } elseif (isset($filtres['nature'])) {
            $produits = $repo->findBy(['nature' => $filtres['nature']]);
        } elseif (isset($filtres['concepts'])) {
            $produits = $repo->findByConceptsRgpd($filtres['concepts']);
        } else {
            $produits = [];
        }

        foreach ($produits as $produit) {
            $ligne = [];
            foreach ($colonnes as $colonne) {
                $champ = $colonne->champ;
                if ($champ === null) {
                    $ligne[] = 'N/A';
                } else {
                    $getter = 'get' . ucfirst($champ);
                    $valeur = $produit->$getter();

                    // Si c'est un tableau, le convertir en string
                    if (is_array($valeur)) {
                        $ligne[] = implode(', ', $valeur);
                    } else {
                        $ligne[] = $valeur;
                    }
                }
            }
            // Écrire les lignes de données
            fputcsv($handle, $ligne, ';');
        }

        rewind($handle);
        // Lire tout le contenu du fichier virtuel et le met dans une string PHP
        $fileContent = stream_get_contents($handle);         // the generated file content

        // Ferme et libère la mémoire
        fclose($handle);
        $response = new Response($fileContent);
        $date = new DateTimeImmutable();
        $label = $registre->label;
        $fileName = $date->format('Y-m-d') . ' ' . $label . '.csv';

        $disposition = HeaderUtils::makeDisposition(
            HeaderUtils::DISPOSITION_ATTACHMENT,
            $fileName);

        $response->headers->set('Content-Disposition', $disposition);
        $response->headers->set('Content-Type', 'text/csv; charset=utf-8');

        return $response;

    }

    #[Route('/product/search', name: 'app_product_search')]
    public function searchProduct(Request $request, EntityManagerInterface $em): Response
    {
        $search = $request->query->get('q');
        $extended = $request->query->get('mode');
        $rankingMin = $request->query->get('minimum-ranking');
        $nature = $request->query->get('nature');
        $domaine = $request->query->get('domaine');
        $valide = $request->query->get('valide');
        $libreService = $request->query->get('libreService');

        // Utilisation du service TunnelConfig
        $step2 = $this->tunnelConfig->getStep(2);
        $step8 = $this->tunnelConfig->getStep(8);

        $natures = [];
        if ($step2) {
            if ($step2->button_1_title !== null) {
                $natures[$step2->button_1_title] = $step2->button_1_title;
            }
            if ($step2->button_2_title !== null) {
                $natures[$step2->button_2_title] = $step2->button_2_title;
            }
            if ($step2->button_3_title !== null) {
                $natures[$step2->button_3_title] = $step2->button_3_title;
            }
        }

        $domaines = [];
        if ($step8 && $step8->tags !== null && isset($step8->tags[0])) {
            $tagGroup = $step8->tags[0];
            for ($i = 1; $i <= 8; $i++) {
                $tagKey = "tag_{$i}";
                if (isset($tagGroup[$tagKey]['text'])) {
                    $domaines[$tagGroup[$tagKey]['text']] = $tagGroup[$tagKey]['text'];
                }
            }
        }

        $productList = $this->entityManager->getRepository(Product::class)->findBySearchFilters($search, $extended, $rankingMin, $nature, $domaine, $valide, $libreService);

        $rankingMax = 0;
        $productScreens = [];
        foreach ($productList as $product) {
            $productScreens[$product->getId()] = $product->getProductScreenURL();
            if ($product->getRanking() > $rankingMax) {
                $rankingMax = $product->getRanking();
            }
        }

        usort($productList, function ($a, $b) {
            return $b->getRanking() <=> $a->getRanking();
        });

        return $this->render('product/index.html.twig', [
            'productList' => $productList,
            'productScreens' => $productScreens,
            'rankingMax' => $rankingMax,
            'productPerPage' => $this->appConfig->getProductPerPage(),
            'natures' => $natures,
            'selectedNature' => $nature,
            'selectedRankingMin' => $rankingMin,
            'domaines' => $domaines,
            'selectedDomaine' => $domaine,
            'valide' => $valide,
            'libreService' => $libreService,
        ]);
    }
}
