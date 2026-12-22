<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests pour AccueilController
 * 
 * Couvre :
 * - Accès à la page d'accueil
 */
class AccueilControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    // ========================================================================
    // TESTS DE LA PAGE D'ACCUEIL
    // ========================================================================

    /**
     * Test que la page d'accueil est accessible
     */
    public function testHomePageIsAccessible(): void
    {
        $this->client->request('GET', '/');
        
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    /**
     * Test que la page d'accueil retourne du HTML
     */
    public function testHomePageReturnsHtml(): void
    {
        $this->client->request('GET', '/');
        
        $this->assertStringContainsString('<!doctype html>', $this->client->getResponse()->getContent());
    }

    /**
     * Test que la route est correctement nommée
     */
    public function testHomeRouteName(): void
    {
        $url = $this->client->getContainer()->get('router')->generate('app_accueil');
        
        $this->assertEquals('/', $url);
    }

    /**
     * Test que la page d'accueil est accessible sans authentification
     */
    public function testHomePageAccessibleWithoutAuthentication(): void
    {
        $this->client->request('GET', '/');
        
        $this->assertResponseIsSuccessful();
    }
}
