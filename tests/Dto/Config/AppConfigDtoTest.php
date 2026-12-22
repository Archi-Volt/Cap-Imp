<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Dto\Config;

use App\Dto\Config\AppConfigDto;
use PHPUnit\Framework\TestCase;

class AppConfigDtoTest extends TestCase
{
    public function testFromArray(): void
    {
        $data = [
            'create_product' => 4.0,
            'product_per_page' => 20,
            'seek' => ['weight' => 1],
            'time' => ['weight' => 1, 'max' => 30],
            'click' => ['weight' => 1],
            'open' => ['weight' => 1],
        ];
        
        $dto = AppConfigDto::fromArray($data);
        
        $this->assertEquals(4.0, $dto->createProduct);
        $this->assertEquals(20, $dto->productPerPage);
        $this->assertEquals(['weight' => 1], $dto->seek);
        $this->assertEquals(['weight' => 1, 'max' => 30], $dto->time);
    }

    public function testToArray(): void
    {
        $dto = new AppConfigDto(
            createProduct: 4.0,
            productPerPage: 20,
            seek: ['weight' => 1],
            time: ['weight' => 1, 'max' => 30],
            click: ['weight' => 1],
            open: ['weight' => 1],
        );
        
        $array = $dto->toArray();
        
        $this->assertArrayHasKey('create_product', $array);
        $this->assertArrayHasKey('product_per_page', $array);
        $this->assertArrayHasKey('seek', $array);
        $this->assertArrayHasKey('time', $array);
        $this->assertArrayHasKey('click', $array);
        $this->assertArrayHasKey('open', $array);
    }

    public function testGetProductPerPage(): void
    {
        $dto = new AppConfigDto(
            createProduct: 4.0,
            productPerPage: 25,
            seek: [],
            time: [],
            click: [],
            open: [],
        );
        
        $this->assertEquals(25, $dto->productPerPage);
    }


}
