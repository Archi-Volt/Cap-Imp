<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Service\Config;

use App\Dto\Config\UserConfigListDto;
use App\Service\Config\ConfigLoaderInterface;
use App\Service\Config\UserConfigService;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires pour UserConfigService
 * 
 * Couvre :
 * - Construction du service
 * - Récupération de la configuration
 * - Récupération des noms de profils
 */
class UserConfigServiceTest extends TestCase
{
    private $mockConfigLoader;
    private $userConfigService;

    protected function setUp(): void
    {
        $this->mockConfigLoader = $this->createMock(ConfigLoaderInterface::class);
    }

    // ========================================================================
    // TESTS DE CONSTRUCTION
    // ========================================================================

    /**
     * Test de la construction avec une configuration valide
     */
    public function testConstructWithValidConfig(): void
    {
        $configData = [
            'profiles' => [
                ['name' => 'Profil 1', 'label' => 'Label 1'],
                ['name' => 'Profil 2', 'label' => 'Label 2'],
                ['name' => 'Profil 3', 'label' => 'Label 3'],
            ]
        ];

        $this->mockConfigLoader
            ->method('load')
            ->with('config/user/config.json', null)
            ->willReturn($configData);

        $this->userConfigService = new UserConfigService($this->mockConfigLoader);

        $this->assertInstanceOf(UserConfigService::class, $this->userConfigService);
    }

    /**
     * Test de la construction avec une configuration vide
     */
    public function testConstructWithEmptyConfig(): void
    {
        $configData = [
            'profiles' => []
        ];

        $this->mockConfigLoader
            ->method('load')
            ->willReturn($configData);

        $this->userConfigService = new UserConfigService($this->mockConfigLoader);

        $this->assertInstanceOf(UserConfigService::class, $this->userConfigService);
    }

    /**
     * Test de la construction avec un chemin de config personnalisé
     */
    public function testConstructWithCustomConfigPath(): void
    {
        $configData = [
            'profiles' => [
                ['name' => 'Test Profile', 'label' => 'Test Label'],
            ]
        ];

        $this->mockConfigLoader
            ->method('load')
            ->with('custom/path/config.json', 'custom/schema.json')
            ->willReturn($configData);

        $this->userConfigService = new UserConfigService(
            $this->mockConfigLoader,
            'custom/path/config.json',
            'custom/schema.json'
        );

        $this->assertInstanceOf(UserConfigService::class, $this->userConfigService);
    }

    // ========================================================================
    // TESTS DE getConfig()
    // ========================================================================

    /**
     * Test de la récupération de la configuration complète
     */
    public function testGetConfig(): void
    {
        $configData = [
            'profiles' => [
                ['name' => 'Profil 1', 'label' => 'Label 1'],
                ['name' => 'Profil 2', 'label' => 'Label 2'],
            ]
        ];

        $this->mockConfigLoader
            ->method('load')
            ->willReturn($configData);

        $this->userConfigService = new UserConfigService($this->mockConfigLoader);

        $config = $this->userConfigService->getConfig();

        $this->assertInstanceOf(UserConfigListDto::class, $config);
    }

    // ========================================================================
    // TESTS DE getProfileNames()
    // ========================================================================

    /**
     * Test de la récupération des noms de profils
     */
    public function testGetProfileNames(): void
    {
        // Structure attendue : UserConfigListDto cherche une config avec attribute='profile'
        // UserConfigDto::getProfileNames() accède à $this->profiles[0]
        $configData = [
            ['attribute' => 'profile', 'profiles' => [
                [
                    ['name' => 'Profil 1', 'label' => 'Label 1'],
                    ['name' => 'Profil 2', 'label' => 'Label 2'],
                    ['name' => 'Profil 3', 'label' => 'Label 3'],
                ]
            ]]
        ];

        $this->mockConfigLoader
            ->method('load')
            ->willReturn($configData);

        $this->userConfigService = new UserConfigService($this->mockConfigLoader);

        $profileNames = $this->userConfigService->getProfileNames();

        $this->assertIsArray($profileNames);
        $this->assertCount(3, $profileNames);
        $this->assertContains('Profil 1', $profileNames);
        $this->assertContains('Profil 2', $profileNames);
        $this->assertContains('Profil 3', $profileNames);
    }

    /**
     * Test de getProfileNames avec une configuration vide
     */
    public function testGetProfileNamesEmpty(): void
    {
        $configData = [
            'profiles' => []
        ];

        $this->mockConfigLoader
            ->method('load')
            ->willReturn($configData);

        $this->userConfigService = new UserConfigService($this->mockConfigLoader);

        $profileNames = $this->userConfigService->getProfileNames();

        $this->assertIsArray($profileNames);
        $this->assertEmpty($profileNames);
    }

    /**
     * Test de getProfileNames avec des profils sans nom
     */
    public function testGetProfileNamesWithEmptyNames(): void
    {
        $configData = [
            'profiles' => [
                ['name' => '', 'label' => 'Label 1'],
                ['name' => 'Profil 2', 'label' => 'Label 2'],
            ]
        ];

        $this->mockConfigLoader
            ->method('load')
            ->willReturn($configData);

        $this->userConfigService = new UserConfigService($this->mockConfigLoader);

        $profileNames = $this->userConfigService->getProfileNames();

        $this->assertIsArray($profileNames);
        // Le DTO devrait filtrer les noms vides
        $this->assertNotContains('', $profileNames);
    }
}
