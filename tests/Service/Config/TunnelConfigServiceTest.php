<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Service\Config;

use App\Dto\Config\TunnelConfigDto;
use App\Dto\Config\TunnelStepDto;
use App\Service\Config\JsonConfigLoader;
use App\Service\Config\TunnelConfigService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

class TunnelConfigServiceTest extends TestCase
{
    private TunnelConfigService $service;
    private string $projectDir;

    protected function setUp(): void
    {
        $this->projectDir = __DIR__ . '/../../../';
        $params = new ParameterBag([
            'kernel.project_dir' => $this->projectDir,
        ]);
        
        $loader = new JsonConfigLoader($params);
        $this->service = new TunnelConfigService($loader);
    }

    public function testGetConfig(): void
    {
        $config = $this->service->getConfig();
        
        $this->assertInstanceOf(TunnelConfigDto::class, $config);
    }

    public function testGetStepExisting(): void
    {
        $step = $this->service->getStep(1);
        
        $this->assertInstanceOf(TunnelStepDto::class, $step);
        $this->assertEquals(1, $step->step);
    }

    public function testGetStepNonExisting(): void
    {
        $step = $this->service->getStep(999);
        
        $this->assertNull($step);
    }

    public function testHasStepExisting(): void
    {
        $this->assertTrue($this->service->hasStep(1));
    }

    public function testHasStepNonExisting(): void
    {
        $this->assertFalse($this->service->hasStep(999));
    }

    public function testGetAllSteps(): void
    {
        $steps = $this->service->getAllSteps();
        
        $this->assertIsArray($steps);
        $this->assertNotEmpty($steps);
        
        foreach ($steps as $step) {
            $this->assertInstanceOf(TunnelStepDto::class, $step);
        }
    }

    public function testGetStepCount(): void
    {
        $count = $this->service->getStepCount();
        
        $this->assertIsInt($count);
        $this->assertGreaterThan(0, $count);
    }

    public function testGetTabTitle(): void
    {
        $title = $this->service->getTabTitle(1);
        
        $this->assertIsString($title);
        $this->assertNotEmpty($title);
    }

    public function testGetTitle(): void
    {
        $title = $this->service->getTitle(1);
        
        $this->assertIsString($title);
        $this->assertNotEmpty($title);
    }

    public function testGetButtons(): void
    {
        // Step 2 has buttons
        $buttons = $this->service->getButtons(2);
        
        $this->assertIsArray($buttons);
        
        if (!empty($buttons)) {
            foreach ($buttons as $button) {
                $this->assertArrayHasKey('title', $button);
                $this->assertArrayHasKey('value', $button);
            }
        }
    }

    public function testGetTags(): void
    {
        // Step 5 has tags
        $tags = $this->service->getTags(5);
        
        if ($tags !== null) {
            $this->assertIsArray($tags);
        }
    }

    public function testGetStepByNumber(): void
    {
        // This is a deprecated method, but should still work
        $step = $this->service->getStepByNumber(1);
        
        $this->assertInstanceOf(TunnelStepDto::class, $step);
        $this->assertEquals(1, $step->step);
    }
}
