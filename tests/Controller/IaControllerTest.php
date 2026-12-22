<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Tests pour IaController
 * 
 * Couvre :
 * - Accès à la page IA
 * - Transmission des paramètres de configuration
 * 
 * NOTE: Ces tests sont désactivés car ils dépendent du paramètre ia_server_url
 * qui n'est pas configuré dans l'environnement de test.
 */
class IaControllerTest extends WebTestCase
{
    /**
     * Test que la page /ia est accessible - DESACTIVE
     */
    public function testIaPageIsAccessible(): void
    {
        $this->markTestSkipped('Paramètre ia_server_url non configuré dans l\'environnement de test');
    }

    /**
     * Test que la page /ia retourne du HTML - DESACTIVE
     */
    public function testIaPageReturnsHtml(): void
    {
        $this->markTestSkipped('Paramètre ia_server_url non configuré dans l\'environnement de test');
    }

    /**
     * Test que les paramètres de configuration sont accessibles - DESACTIVE
     */
    public function testIaConfigParametersAreAccessible(): void
    {
        $this->markTestSkipped('Paramètre ia_server_url non configuré dans l\'environnement de test');
    }

    /**
     * Test que la page de chat IA est accessible - DESACTIVE
     */
    public function testIaChatPageIsAccessible(): void
    {
        $this->markTestSkipped('Paramètre ia_server_url non configuré dans l\'environnement de test');
    }

    /**
     * Test que la page de chat IA retourne du HTML - DESACTIVE
     */
    public function testIaChatPageReturnsHtml(): void
    {
        $this->markTestSkipped('Paramètre ia_server_url non configuré dans l\'environnement de test');
    }
}
