<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\DataFixtures\UnitTests;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Product;

class ProductUnitTestFixtures extends Fixture
{

    public function load(ObjectManager $manager): void
    {
        // Exemple : création de 5 produits fictifs
        for ($i = 0; $i < 5; $i++) {
            $product = new Product();
            $product->setProductName('Product ' . $i);
            $product->setProductDescription('Description for Product ' . $i);
            $product->setProductScreenURL(['https://example.com/product' . $i . '.jpg']);
            $product->setProductInstructions('Instructions for Product ' . $i);
            $product->setProductTermsofuse('Terms for Product ' . $i);
            $product->setDomaine('Domain ' . $i);
            $product->setNature('Nature ' . $i);
            $product->setValide(true);
            $product->setRanking($i * 1.5);
            $product->setUrl('https://example.com/product' . $i);
            $product->setTags(['tag1', 'tag2']);
            $product->setConcepts(['concept1', 'concept2']);
            $product->setOther(['key' . $i => 'value' . $i]);

            $manager->persist($product);
        }

        $manager->flush();
    }

}