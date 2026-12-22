<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Dto\Config;

use App\Dto\Config\TunnelStepDto;
use PHPUnit\Framework\TestCase;

class TunnelStepDtoTest extends TestCase
{
    public function testFromArrayWithBasicFields(): void
    {
        $data = [
            'step' => 1,
            'title' => 'My Title',
        ];
        
        $dto = TunnelStepDto::fromArray($data);
        
        $this->assertEquals(1, $dto->step);
        $this->assertEquals('My Title', $dto->title);
        $this->assertNull($dto->tab_title);
        $this->assertNull($dto->desc);
    }

    public function testFromArrayWithAllFields(): void
    {
        $data = [
            'step' => 2,
            'tab_title' => 'Tab Title',
            'title' => 'Main Title',
            'desc' => 'Description',
            'button_next' => 'Next',
            'button_1_title' => 'Button 1',
            'button_1_value' => 'value1',
            'button_2_title' => 'Button 2',
            'button_2_value' => 'value2',
            'tags' => [['tag_1' => ['text' => 'Tag 1']]],
        ];
        
        $dto = TunnelStepDto::fromArray($data);
        
        $this->assertEquals(2, $dto->step);
        $this->assertEquals('Tab Title', $dto->tab_title);
        $this->assertEquals('Main Title', $dto->title);
        $this->assertEquals('Description', $dto->desc);
        $this->assertEquals('Next', $dto->button_next);
        $this->assertEquals('Button 1', $dto->button_1_title);
        $this->assertEquals('value1', $dto->button_1_value);
        $this->assertEquals('Button 2', $dto->button_2_title);
        $this->assertEquals('value2', $dto->button_2_value);
    }

    public function testToArrayOnlyIncludesNonNullFields(): void
    {
        $dto = new TunnelStepDto(
            step: 1,
            title: 'Title',
            tab_title: null,
            desc: null,
        );
        
        $array = $dto->toArray();
        
        $this->assertArrayHasKey('step', $array);
        $this->assertArrayHasKey('title', $array);
        $this->assertArrayNotHasKey('tab_title', $array);
        $this->assertArrayNotHasKey('desc', $array);
    }

    public function testGetTag(): void
    {
        $tags = [
            ['tag_1' => ['text' => 'Tag 1']],
            ['tag_2' => ['text' => 'Tag 2']],
        ];
        
        $dto = new TunnelStepDto(
            step: 1,
            tags: $tags,
        );
        
        $this->assertEquals(['tag_1' => ['text' => 'Tag 1']], $dto->getTag(1));
        $this->assertEquals(['tag_2' => ['text' => 'Tag 2']], $dto->getTag(2));
        $this->assertNull($dto->getTag(3));
    }

    public function testHasTag(): void
    {
        $tags = [
            ['tag_1' => ['text' => 'Tag 1']],
        ];
        
        $dto = new TunnelStepDto(
            step: 1,
            tags: $tags,
        );
        
        $this->assertTrue($dto->hasTag(1));
        $this->assertFalse($dto->hasTag(2));
    }
}
