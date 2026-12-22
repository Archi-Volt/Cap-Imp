<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Entity;

use App\Entity\Contact;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires pour l'entité Contact
 * 
 * Couvre :
 * - Getters et setters
 * - Validation des données
 */
class ContactTest extends TestCase
{
    // ========================================================================
    // TESTS DES PROPRIÉTÉS DE BASE
    // ========================================================================

    /**
     * Test du getter et setter pour id
     */
    public function testId(): void
    {
        $contact = new Contact();
        
        $this->assertNull($contact->getId());
        
        // L'ID est en lecture seule (géré par Doctrine)
    }

    /**
     * Test du getter et setter pour emailContact
     */
    public function testEmailContact(): void
    {
        $contact = new Contact();
        
        $contact->setEmailContact('test@example.com');
        $this->assertEquals('test@example.com', $contact->getEmailContact());
    }

    /**
     * Test du getter et setter pour consent
     */
    public function testConsent(): void
    {
        $contact = new Contact();
        
        $contact->setConsent(true);
        $this->assertTrue($contact->isConsent());

        $contact->setConsent(false);
        $this->assertFalse($contact->isConsent());
    }

    // ========================================================================
    // TESTS DE VALIDATION DES DONNÉES
    // ========================================================================

    /**
     * Test de la création d'un contact avec des valeurs valides
     */
    public function testContactWithValidData(): void
    {
        $contact = new Contact();
        $contact->setEmailContact('valid@example.com');
        $contact->setConsent(true);
        
        $this->assertEquals('valid@example.com', $contact->getEmailContact());
        $this->assertTrue($contact->isConsent());
    }

    /**
     * Test de la création d'un contact avec un email vide
     */
    public function testContactWithEmptyEmail(): void
    {
        $contact = new Contact();
        $contact->setEmailContact('');
        
        $this->assertEquals('', $contact->getEmailContact());
    }

    /**
     * Test de la création d'un contact avec consentement non défini
     */
    public function testContactWithDefaultConsent(): void
    {
        $contact = new Contact();
        
        // Le consentement par défaut doit être null
        $this->assertNull($contact->isConsent());
    }

    /**
     * Test de la création d'un contact avec consentement par défaut
     */
    public function testContactDefaultConsent(): void
    {
        $contact = new Contact();
        
        // Le consentement par défaut doit être null
        $this->assertNull($contact->isConsent());
    }

    // ========================================================================
    // TESTS DE SÉRIALISATION
    // ========================================================================

    /**
     * Test de la création d'un contact complet
     */
    public function testCompleteContactCreation(): void
    {
        $contact = new Contact();
        $contact->setEmailContact('complete@example.com');
        $contact->setConsent(true);
        
        $this->assertEquals('complete@example.com', $contact->getEmailContact());
        $this->assertTrue($contact->isConsent());
    }

    /**
     * Test de la mise à jour d'un contact
     */
    public function testUpdateContact(): void
    {
        $contact = new Contact();
        $contact->setEmailContact('original@example.com');
        $contact->setConsent(true);
        
        $this->assertEquals('original@example.com', $contact->getEmailContact());
        $this->assertTrue($contact->isConsent());

        $contact->setEmailContact('updated@example.com');
        $contact->setConsent(false);
        
        $this->assertEquals('updated@example.com', $contact->getEmailContact());
        $this->assertFalse($contact->isConsent());
    }
}
