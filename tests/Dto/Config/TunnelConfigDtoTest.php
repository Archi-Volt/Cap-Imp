<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Dto\Config;

use App\Dto\Config\TunnelConfigDto;
use App\Dto\Config\TunnelStepDto;
use PHPUnit\Framework\TestCase;

class TunnelConfigDtoTest extends TestCase
{
    public function testFromArray(): void
    {
        $data = [
            ['step' => 1, 'title' => 'Step 1'],
            ['step' => 2, 'title' => 'Step 2'],
        ];
        
        $dto = TunnelConfigDto::fromArray($data);
        
        $this->assertCount(2, $dto->steps);
        $this->assertInstanceOf(TunnelStepDto::class, $dto->steps[0]);
        $this->assertEquals(1, $dto->steps[0]->step);
        $this->assertEquals('Step 1', $dto->steps[0]->title);
    }

    public function testToArray(): void
    {
        $step1 = new TunnelStepDto(step: 1, title: 'Step 1');
        $step2 = new TunnelStepDto(step: 2, title: 'Step 2');
        $dto = new TunnelConfigDto($step1, $step2);
        
        $array = $dto->toArray();
        
        $this->assertCount(2, $array);
        $this->assertEquals(1, $array[0]['step']);
        $this->assertEquals('Step 1', $array[0]['title']);
    }

    public function testGetStep(): void
    {
        $step1 = new TunnelStepDto(step: 1, title: 'Step 1');
        $step2 = new TunnelStepDto(step: 2, title: 'Step 2');
        $dto = new TunnelConfigDto($step1, $step2);
        
        $this->assertEquals($step1, $dto->getStep(1));
        $this->assertEquals($step2, $dto->getStep(2));
        $this->assertNull($dto->getStep(3));
    }

    public function testHasStep(): void
    {
        $step1 = new TunnelStepDto(step: 1, title: 'Step 1');
        $dto = new TunnelConfigDto($step1);
        
        $this->assertTrue($dto->hasStep(1));
        $this->assertFalse($dto->hasStep(2));
    }

    public function testGetAllSteps(): void
    {
        $step1 = new TunnelStepDto(step: 1, title: 'Step 1');
        $step2 = new TunnelStepDto(step: 2, title: 'Step 2');
        $dto = new TunnelConfigDto($step1, $step2);
        
        $steps = $dto->getAllSteps();
        
        $this->assertCount(2, $steps);
        $this->assertEquals($step1, $steps[0]);
        $this->assertEquals($step2, $steps[1]);
    }

    public function testCount(): void
    {
        $step1 = new TunnelStepDto(step: 1, title: 'Step 1');
        $step2 = new TunnelStepDto(step: 2, title: 'Step 2');
        $dto = new TunnelConfigDto($step1, $step2);
        
        $this->assertEquals(2, $dto->count());
    }
}
