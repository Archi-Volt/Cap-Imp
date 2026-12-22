<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests pour RGPDController
 * 
 * Couvre :
 * - Accès à la page RGPD
 */
class RGPDControllerTest extends WebTestCase
{
    private $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    // ========================================================================
    // TESTS DE LA PAGE RGPD
    // ========================================================================

    /**
     * Test que la page /RGPD est accessible
     */
    public function testRGPDPageIsAccessible(): void
    {
        $this->client->request('GET', '/RGPD');
        
        $this->assertResponseIsSuccessful();
        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
    }

    /**
     * Test que la page /RGPD retourne du HTML
     */
    public function testRGPDPageReturnsHtml(): void
    {
        $this->client->request('GET', '/RGPD');
        
        $this->assertStringContainsString('<!doctype html>', $this->client->getResponse()->getContent());
    }

    /**
     * Test que la route est correctement nommée
     */
    public function testRGPDRouteName(): void
    {
        $url = $this->client->getContainer()->get('router')->generate('app_RGPD');
        
        $this->assertEquals('/RGPD', $url);
    }

    /**
     * Test que la page RGPD est accessible sans authentification
     */
    public function testRGPDPageAccessibleWithoutAuthentication(): void
    {
        $this->client->request('GET', '/RGPD');
        
        $this->assertResponseIsSuccessful();
    }
}
