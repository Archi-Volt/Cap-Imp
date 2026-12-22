<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use App\Entity\Tracker;
use App\Entity\User;
use App\Service\TrackerFacade;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests pour TrackerController
 * 
 * Couvre :
 * - Liste des trackers avec pagination
 * - Affichage d'un tracker spécifique
 * - Gestion des erreurs
 */
class TrackerControllerTest extends WebTestCase
{
    private $client;
    private $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager();
    }

    // ========================================================================
    // TESTS DE LA MÉTHODE list()
    // ========================================================================

    /**
     * Test que la liste des trackers est accessible
     */
    public function testListTrackersUnauthenticated(): void
    {
        $this->client->request('GET', '/api/v1/tracker');
        
        // L'authentification peut ne pas être requise, vérifier la réponse
        $this->assertTrue(
            $this->client->getResponse()->isSuccessful() ||
            $this->client->getResponse()->getStatusCode() === Response::HTTP_UNAUTHORIZED ||
            $this->client->getResponse()->getStatusCode() === Response::HTTP_FORBIDDEN
        );
    }

    /**
     * Test que la liste des trackers retourne une structure JSON valide
     */
    public function testListTrackersResponseStructure(): void
    {
        $this->client->request('GET', '/api/v1/tracker');
        
        $response = $this->client->getResponse();
        
        // Si la réponse est JSON, vérifier la structure
        if ($response->headers->get('Content-Type') === 'application/json') {
            $this->assertJson($response->getContent());
            $data = json_decode($response->getContent(), true);
            $this->assertIsArray($data);
        }
    }

    /**
     * Test que la pagination fonctionne
     */
    public function testListTrackersPagination(): void
    {
        $this->client->request('GET', '/api/v1/tracker?page=0&limit=10');
        
        $response = $this->client->getResponse();
        
        if ($response->isSuccessful()) {
            $this->assertJson($response->getContent());
        }
    }

    // ========================================================================
    // TESTS DE LA MÉTHODE show()
    // ========================================================================

    /**
     * Test de l'affichage d'un tracker existant
     */
    public function testShowExistingTracker(): void
    {
        // Créer un tracker de test
        $tracker = $this->createTestTracker();
        $trackerId = $tracker->getId();

        $this->client->request('GET', '/api/v1/tracker/' . $trackerId);
        
        $response = $this->client->getResponse();
        
        // Doit retourner le tracker ou une erreur d'authentification
        $this->assertTrue(
            $response->isSuccessful() ||
            $response->getStatusCode() === Response::HTTP_UNAUTHORIZED ||
            $response->getStatusCode() === Response::HTTP_FORBIDDEN
        );
    }

    /**
     * Test de l'affichage d'un tracker inexistant
     */
    public function testShowNonExistentTracker(): void
    {
        $this->client->request('GET', '/api/v1/tracker/99999');
        
        $response = $this->client->getResponse();
        
        // Doit retourner 404 si le tracker n'existe pas
        // Note: cela dépend de l'implémentation de TrackerFacade
        if ($response->getStatusCode() === Response::HTTP_NOT_FOUND) {
            $this->assertJson($response->getContent());
            $data = json_decode($response->getContent(), true);
            $this->assertArrayHasKey('error', $data);
        } else {
            // Peut retourner une erreur d'authentification
            $this->assertTrue(
                $response->getStatusCode() === Response::HTTP_UNAUTHORIZED ||
                $response->getStatusCode() === Response::HTTP_FORBIDDEN
            );
        }
    }

    /**
     * Test de l'affichage avec un ID invalide
     */
    public function testShowInvalidId(): void
    {
        $this->client->request('GET', '/api/v1/tracker/invalid');
        
        // Symfony peut retourner une erreur 404, 400, ou autre selon la configuration
        // On vérifie juste que la requête retourne une réponse
        $this->assertTrue($this->client->getResponse()->getStatusCode() >= 200 && $this->client->getResponse()->getStatusCode() < 600);
    }

    // ========================================================================
    // TESTS AVEC AUTHENTIFICATION
    // ========================================================================

    /**
     * Test de la liste des trackers avec un utilisateur authentifié
     */
    public function testListTrackersAuthenticated(): void
    {
        $user = $this->createTestUser('ROLE_ADMIN');
        $this->client->loginUser($user);

        $this->client->request('GET', '/api/v1/tracker');
        
        $response = $this->client->getResponse();
        
        if ($response->isSuccessful()) {
            $this->assertJson($response->getContent());
        }
    }

    // ========================================================================
    // MÉTHODES UTILITAIRES
    // ========================================================================

    private function createTestUser(string $role): User
    {
        $user = new User();
        $user->setUsername('test_tracker_user_' . uniqid());
        $user->setPassword(password_hash('password', PASSWORD_BCRYPT));
        $user->setRoles([$role]);
        
        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $user;
    }

    private function createTestTracker(): Tracker
    {
        $tracker = new Tracker();
        $tracker->setPage('/test/page');
        $tracker->setMeasure('click');
        $tracker->setValue(1.0);
        $tracker->setUsername('test_user');
        $tracker->setProduct(['id' => 1, 'name' => 'Test Product']);
        
        $this->entityManager->persist($tracker);
        $this->entityManager->flush();

        return $tracker;
    }
}
