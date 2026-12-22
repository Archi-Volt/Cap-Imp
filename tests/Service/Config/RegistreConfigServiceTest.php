<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Service\Config;

use App\Dto\Config\RegistreConfigDto;
use App\Dto\Config\RegistreDto;
use App\Service\Config\JsonConfigLoader;
use App\Service\Config\RegistreConfigService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

class RegistreConfigServiceTest extends TestCase
{
    private RegistreConfigService $service;
    private string $projectDir;

    protected function setUp(): void
    {
        $this->projectDir = __DIR__ . '/../../../';
        $params = new ParameterBag([
            'kernel.project_dir' => $this->projectDir,
        ]);
        
        $loader = new JsonConfigLoader($params);
        $this->service = new RegistreConfigService($loader);
    }

    public function testGetConfig(): void
    {
        $config = $this->service->getConfig();
        
        $this->assertInstanceOf(RegistreConfigDto::class, $config);
    }

    public function testGetRegistreExisting(): void
    {
        $registre = $this->service->getRegistre('rgpd');
        
        $this->assertInstanceOf(RegistreDto::class, $registre);
        $this->assertEquals('RGPD', $registre->label);
    }

    public function testGetRegistreNonExisting(): void
    {
        $registre = $this->service->getRegistre('nonexistent');
        
        $this->assertNull($registre);
    }

    public function testHasRegistreExisting(): void
    {
        $this->assertTrue($this->service->hasRegistre('rgpd'));
        $this->assertTrue($this->service->hasRegistre('ia_act'));
    }

    public function testHasRegistreNonExisting(): void
    {
        $this->assertFalse($this->service->hasRegistre('nonexistent'));
    }

    public function testGetRegistreKeys(): void
    {
        $keys = $this->service->getRegistreKeys();
        
        $this->assertIsArray($keys);
        $this->assertContains('rgpd', $keys);
        $this->assertContains('ia_act', $keys);
    }

    public function testGetAllRegistres(): void
    {
        $registres = $this->service->getAllRegistres();
        
        $this->assertIsArray($registres);
        $this->assertNotEmpty($registres);
        
        foreach ($registres as $registre) {
            $this->assertInstanceOf(RegistreDto::class, $registre);
        }
    }

    public function testGetFiltres(): void
    {
        $filtres = $this->service->getFiltres('rgpd');
        
        $this->assertIsArray($filtres);
        $this->assertArrayHasKey('concepts', $filtres);
    }

    public function testGetConcepts(): void
    {
        $concepts = $this->service->getConcepts('rgpd');
        
        $this->assertIsArray($concepts);
        $this->assertNotEmpty($concepts);
    }

    public function testGetNature(): void
    {
        $nature = $this->service->getNature('ia_act');
        
        $this->assertIsString($nature);
        $this->assertEquals('Modèle/Agent IA', $nature);
    }

    public function testGetColonnes(): void
    {
        $colonnes = $this->service->getColonnes('rgpd');
        
        $this->assertIsArray($colonnes);
        $this->assertNotEmpty($colonnes);
        
        foreach ($colonnes as $colonne) {
            $this->assertArrayHasKey('label', $colonne);
            $this->assertArrayHasKey('champ', $colonne);
        }
    }

    public function testGetLabel(): void
    {
        $label = $this->service->getLabel('rgpd');
        
        $this->assertIsString($label);
        $this->assertEquals('RGPD', $label);
    }

    public function testGetLabelNonExisting(): void
    {
        $label = $this->service->getLabel('nonexistent');
        
        $this->assertNull($label);
    }
}
