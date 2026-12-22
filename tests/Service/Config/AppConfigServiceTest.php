<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Service\Config;

use App\Dto\Config\AppConfigDto;
use App\Service\Config\AppConfigService;
use App\Service\Config\JsonConfigLoader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;

class AppConfigServiceTest extends TestCase
{
    private AppConfigService $service;
    private string $projectDir;

    protected function setUp(): void
    {
        $this->projectDir = __DIR__ . '/../../../';
        $params = new ParameterBag([
            'kernel.project_dir' => $this->projectDir,
        ]);
        
        $loader = new JsonConfigLoader($params);
        $this->service = new AppConfigService($loader);
    }

    public function testGetConfig(): void
    {
        $config = $this->service->getConfig();
        
        $this->assertInstanceOf(AppConfigDto::class, $config);
    }

    public function testGetProductPerPage(): void
    {
        $productPerPage = $this->service->getProductPerPage();
        
        $this->assertIsInt($productPerPage);
        $this->assertGreaterThan(0, $productPerPage);
    }

    public function testGetCreateProductVersion(): void
    {
        $version = $this->service->getCreateProductVersion();
        
        $this->assertIsFloat($version);
    }

    public function testGetSeekConfig(): void
    {
        $config = $this->service->getSeekConfig();
        
        $this->assertIsArray($config);
        $this->assertArrayHasKey('weight', $config);
    }

    public function testGetTimeConfig(): void
    {
        $config = $this->service->getTimeConfig();
        
        $this->assertIsArray($config);
        $this->assertArrayHasKey('weight', $config);
    }

    public function testGetClickConfig(): void
    {
        $config = $this->service->getClickConfig();
        
        $this->assertIsArray($config);
        $this->assertArrayHasKey('weight', $config);
    }

    public function testGetOpenConfig(): void
    {
        $config = $this->service->getOpenConfig();
        
        $this->assertIsArray($config);
        $this->assertArrayHasKey('weight', $config);
    }

    public function testGetTrackingWeight(): void
    {
        $seekWeight = $this->service->getTrackingWeight('seek');
        $timeWeight = $this->service->getTrackingWeight('time');
        $clickWeight = $this->service->getTrackingWeight('click');
        $openWeight = $this->service->getTrackingWeight('open');
        
        $this->assertIsFloat($seekWeight);
        $this->assertIsFloat($timeWeight);
        $this->assertIsFloat($clickWeight);
        $this->assertIsFloat($openWeight);
    }

    public function testGetTrackingWeightUnknown(): void
    {
        $weight = $this->service->getTrackingWeight('unknown');
        
        $this->assertNull($weight);
    }
}
