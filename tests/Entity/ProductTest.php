<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Entity;

use App\Entity\Product;
use PHPUnit\Framework\TestCase;

class ProductTest extends TestCase
{
    public function testGetId()
    {
        $product = new Product();
        $this->assertNull($product->getId());
    }

    public function testGetAndSetProductName()
    {
        $product = new Product();
        $product->setProductName('Test Product');
        $this->assertEquals('Test Product', $product->getProductName());
    }

    public function testGetAndSetProductDescription()
    {
        $product = new Product();
        $product->setProductDescription('Test Description');
        $this->assertEquals('Test Description', $product->getProductDescription());
    }

    public function testGetAndSetProductScreenURL()
    {
        $product = new Product();
        $urls = ['http://example.com/screen1', 'http://example.com/screen2'];
        $product->setProductScreenURL($urls);
        $this->assertEquals($urls, $product->getProductScreenURL());
    }

    public function testGetAndSetProductInstructions()
    {
        $product = new Product();
        $product->setProductInstructions('Test Instructions');
        $this->assertEquals('Test Instructions', $product->getProductInstructions());
    }

    public function testGetAndSetProductTermsofuse()
    {
        $product = new Product();
        $product->setProductTermsofuse('Test Terms');
        $this->assertEquals('Test Terms', $product->getProductTermsofuse());
    }

    public function testGetAndSetDomaine()
    {
        $product = new Product();
        $product->setDomaine('Test Domaine');
        $this->assertEquals('Test Domaine', $product->getDomaine());
        $product->setDomaine(null);
        $this->assertNull($product->getDomaine());
    }

    public function testGetAndSetNature()
    {
        $product = new Product();
        $product->setNature('Test Nature');
        $this->assertEquals('Test Nature', $product->getNature());
        $product->setNature(null);
        $this->assertNull($product->getNature());
    }

    public function testIsAndSetValide()
    {
        $product = new Product();
        $product->setValide(true);
        $this->assertTrue($product->isValide());
        $product->setValide(false);
        $this->assertFalse($product->isValide());
        $product->setValide(null);
        $this->assertNull($product->isValide());
    }

    public function testGetAndSetRanking()
    {
        $product = new Product();
        $product->setRanking(4.5);
        $this->assertEquals(4.5, $product->getRanking());
        $product->setRanking(null);
        $this->assertNull($product->getRanking());
    }

    public function testGetAndSetUrl()
    {
        $product = new Product();
        $product->setUrl('http://example.com');
        $this->assertEquals('http://example.com', $product->getUrl());
        $product->setUrl(null);
        $this->assertNull($product->getUrl());
    }

    public function testGetAndSetTags()
    {
        $product = new Product();
        $tags = ["{\"tag1", "tag2\"}"];
        $product->setTags($tags);
        $result = $product->getTags();
        $this->assertEquals(['tag1', 'tag2'], $result);

        $product->setTags([]);
        $this->assertNull($product->getTags());

        $product->setTags(null);
        $this->assertNull($product->getTags());
    }

    public function testGetAndSetConcepts()
    {
        $product = new Product();
        $concepts = ["{\"concept1", "concept2\"}"];
        $product->setConcepts($concepts);
        $result = $product->getConcepts();
        $this->assertEquals(['concept1', 'concept2'], $result);

        $product->setConcepts([]);
        $this->assertEquals([], $product->getConcepts()); // On vérifie que le résultat est un tableau vide

    }

    public function testGetAndSetOther()
    {
        $product = new Product();
        $other = ['key1: value1; key2: value2'];
        $product->setOther($other);
        $result = $product->getOther();
        $this->assertEquals(['key1' => 'value1', 'key2' => 'value2'], $result);

        $product->setOther([]);
        $this->assertNull($product->getOther());

        $product->setOther(null);
        $this->assertNull($product->getOther());
    }
}