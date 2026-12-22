<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\EventSubscriber;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

// Intercepte toutes les exceptions sur les routes /api/ et retourne une réponse JSON structurée
class ExceptionSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private LoggerInterface                            $logger,
        #[Autowire('%kernel.project_dir%')] private string $projectDir
    )
    {
    }

    public static function getSubscribedEvents(): array
    {
        // s'exécute avant le gestionnaire d'exceptions
        // return the subscribed events, their methods and priorities
        return [
            ExceptionEvent::class =>
                ['processException', 10]
        ];
    }

    public function processException(ExceptionEvent $event): void
    {
        // N'intercepte que les routes /api/
        $request = $event->getRequest();
        if (!str_starts_with($request->getPathInfo(), '/api/')) {
            return;
        }
        $exception = $event->getThrowable();

        $response = new JsonResponse([
            'error' => $exception->getMessage(),
        ]);
        if ($exception instanceof HttpExceptionInterface) {
            // Erreurs HTTP connues (400, 404...)
            $response->setStatusCode($exception->getStatusCode());
        } else {
            // Erreur non anticipée → code 500
            $response->setStatusCode(500);
            // Log dans le logger Symfony
            $this->logger->error('An error occurred while processing your request.');
            // Log dans var/log/api.json.log
            $filePath = $this->projectDir . '/var/log/api.json.log';

            // crée le dossier var/log/ s'il n'existe pas
            if (!is_dir(dirname($filePath))) {
                mkdir(dirname($filePath), 0775, true);
            }
            // Lit les logs existants (tableau vide si fichier absent ou vide)
            $existing = [];
            if (file_exists($filePath) && filesize($filePath) > 0) {
                $existing = json_decode(file_get_contents($filePath), true) ?? [];
            }
            // Ajoute la nouvelle entrée de log
            $existing[] = [
                'date-time' => (new \DateTime())->format('Y-m-d H:i:s'),
                'request' => $request->getRequestUri(),
                'error' => $exception->getMessage(),
            ];
            // Réécrit tout le fichier → tableau JSON valide [{...}, {...}]
            file_put_contents($filePath, json_encode($existing, JSON_PRETTY_PRINT));

        }
        $event->setResponse($response);

    }
}
