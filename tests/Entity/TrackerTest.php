<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Entity;

use App\Entity\Tracker;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires pour l'entité Tracker
 * 
 * Couvre :
 * - Getters et setters
 * - Construction par défaut
 * - Validation des données
 */
class TrackerTest extends TestCase
{
    // ========================================================================
    // TESTS DES PROPRIÉTÉS DE BASE
    // ========================================================================

    /**
     * Test du getter et setter pour id
     */
    public function testId(): void
    {
        $tracker = new Tracker();
        
        $this->assertNull($tracker->getId());
        
        // L'ID est en lecture seule (géré par Doctrine)
    }

    /**
     * Test du getter et setter pour dateTime
     */
    public function testDateTime(): void
    {
        $tracker = new Tracker();
        $dateTime = new \DateTime('2024-01-01 12:00:00');
        
        $tracker->setDateTime($dateTime);
        $this->assertEquals($dateTime, $tracker->getDateTime());
    }

    /**
     * Test du getter et setter pour page
     */
    public function testPage(): void
    {
        $tracker = new Tracker();
        
        $tracker->setPage('/test/page');
        $this->assertEquals('/test/page', $tracker->getPage());
    }

    /**
     * Test du getter et setter pour button
     */
    public function testButton(): void
    {
        $tracker = new Tracker();
        
        $tracker->setButton('test_button');
        $this->assertEquals('test_button', $tracker->getButton());
        
        $tracker->setButton(null);
        $this->assertNull($tracker->getButton());
    }

    /**
     * Test du getter et setter pour product
     */
    public function testProduct(): void
    {
        $tracker = new Tracker();
        $product = ['id' => 1, 'name' => 'Test Product'];
        
        $tracker->setProduct($product);
        $this->assertEquals($product, $tracker->getProduct());
    }

    /**
     * Test du getter et setter pour measure
     */
    public function testMeasure(): void
    {
        $tracker = new Tracker();
        
        $tracker->setMeasure('click');
        $this->assertEquals('click', $tracker->getMeasure());
    }

    /**
     * Test du getter et setter pour value
     */
    public function testValue(): void
    {
        $tracker = new Tracker();
        
        $tracker->setValue(1.5);
        $this->assertEquals(1.5, $tracker->getValue());
        
        $tracker->setValue(0.0);
        $this->assertEquals(0.0, $tracker->getValue());
    }

    /**
     * Test du getter et setter pour username
     */
    public function testUsername(): void
    {
        $tracker = new Tracker();
        
        $tracker->setUsername('test_user');
        $this->assertEquals('test_user', $tracker->getUsername());
    }

    // ========================================================================
    // TESTS DU CONSTRUCTEUR
    // ========================================================================

    /**
     * Test que le constructeur initialise dateTime par défaut
     */
    public function testConstructorInitializesDateTime(): void
    {
        $tracker = new Tracker();
        
        $this->assertInstanceOf(\DateTimeInterface::class, $tracker->getDateTime());
    }

    /**
     * Test que le constructeur initialise dateTime à la date actuelle
     */
    public function testConstructorInitializesDateTimeToNow(): void
    {
        $before = new \DateTime();
        $tracker = new Tracker();
        $after = new \DateTime();
        
        $dateTime = $tracker->getDateTime();
        
        $this->assertGreaterThanOrEqual($before, $dateTime);
        $this->assertLessThanOrEqual($after, $dateTime);
    }

    // ========================================================================
    // TESTS DE VALIDATION DES DONNÉES
    // ========================================================================

    /**
     * Test de la création d'un tracker avec des valeurs valides
     */
    public function testTrackerWithValidData(): void
    {
        $tracker = new Tracker();
        $tracker->setPage('/valid/page');
        $tracker->setButton('valid_button');
        $tracker->setProduct(['id' => 1, 'name' => 'Product']);
        $tracker->setMeasure('click');
        $tracker->setValue(1.0);
        $tracker->setUsername('valid_user');
        
        $this->assertEquals('/valid/page', $tracker->getPage());
        $this->assertEquals('valid_button', $tracker->getButton());
        $this->assertEquals(['id' => 1, 'name' => 'Product'], $tracker->getProduct());
        $this->assertEquals('click', $tracker->getMeasure());
        $this->assertEquals(1.0, $tracker->getValue());
        $this->assertEquals('valid_user', $tracker->getUsername());
    }

    /**
     * Test de la création d'un tracker avec des valeurs minimalistes
     */
    public function testTrackerWithMinimalData(): void
    {
        $tracker = new Tracker();
        $tracker->setPage('/page');
        $tracker->setMeasure('click');
        $tracker->setValue(1.0);
        $tracker->setUsername('user');
        
        $this->assertEquals('/page', $tracker->getPage());
        $this->assertNull($tracker->getButton());
        $this->assertEmpty($tracker->getProduct());
        $this->assertEquals('click', $tracker->getMeasure());
        $this->assertEquals(1.0, $tracker->getValue());
        $this->assertEquals('user', $tracker->getUsername());
    }

    /**
     * Test de la création d'un tracker avec button null
     */
    public function testTrackerWithNullButton(): void
    {
        $tracker = new Tracker();
        $tracker->setButton(null);
        
        $this->assertNull($tracker->getButton());
    }

    /**
     * Test de la création d'un tracker avec product vide
     */
    public function testTrackerWithEmptyProduct(): void
    {
        $tracker = new Tracker();
        $tracker->setProduct([]);
        
        $this->assertEmpty($tracker->getProduct());
    }

    // ========================================================================
    // TESTS DE MISE À JOUR
    // ========================================================================

    /**
     * Test de la mise à jour d'un tracker
     */
    public function testUpdateTracker(): void
    {
        $tracker = new Tracker();
        $tracker->setPage('/original/page');
        $tracker->setButton('original_button');
        $tracker->setMeasure('click');
        $tracker->setValue(1.0);
        $tracker->setUsername('original_user');
        
        $this->assertEquals('/original/page', $tracker->getPage());
        $this->assertEquals('original_button', $tracker->getButton());
        $this->assertEquals('click', $tracker->getMeasure());
        $this->assertEquals(1.0, $tracker->getValue());
        $this->assertEquals('original_user', $tracker->getUsername());

        // Mettre à jour
        $tracker->setPage('/updated/page');
        $tracker->setButton('updated_button');
        $tracker->setMeasure('open');
        $tracker->setValue(2.0);
        $tracker->setUsername('updated_user');
        
        $this->assertEquals('/updated/page', $tracker->getPage());
        $this->assertEquals('updated_button', $tracker->getButton());
        $this->assertEquals('open', $tracker->getMeasure());
        $this->assertEquals(2.0, $tracker->getValue());
        $this->assertEquals('updated_user', $tracker->getUsername());
    }
}
