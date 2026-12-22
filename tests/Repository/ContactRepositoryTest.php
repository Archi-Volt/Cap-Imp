<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Repository;

use App\Entity\Contact;
use App\Repository\ContactRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Tests pour ContactRepository
 * 
 * Couvre :
 * - Méthodes de base (find, findOneBy, findBy, findAll)
 * - Création et suppression de contacts
 */
class ContactRepositoryTest extends KernelTestCase
{
    private $entityManager;
    private $contactRepository;

    protected function setUp(): void
    {
        self::bootKernel();
        
        $this->entityManager = self::getContainer()->get('doctrine')->getManager();
        $this->contactRepository = $this->entityManager->getRepository(Contact::class);
    }

    // ========================================================================
    // TESTS DES MÉTHODES DE BASE
    // ========================================================================

    /**
     * Test de la création et de la récupération d'un contact
     */
    public function testCreateAndFindContact(): void
    {
        // Créer un contact
        $contact = new Contact();
        $contact->setEmailContact('test@example.com');
        $contact->setConsent(true);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        $id = $contact->getId();
        
        // Récupérer le contact
        $found = $this->contactRepository->find($id);
        
        $this->assertNotNull($found);
        $this->assertEquals('test@example.com', $found->getEmailContact());
        $this->assertTrue($found->isConsent());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    /**
     * Test de findOneBy
     */
    public function testFindOneByEmail(): void
    {
        // Créer un contact
        $contact = new Contact();
        $contact->setEmailContact('unique_test@example.com');
        $contact->setConsent(false);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        // Récupérer par email
        $found = $this->contactRepository->findOneBy(['emailContact' => 'unique_test@example.com']);
        
        $this->assertNotNull($found);
        $this->assertEquals('unique_test@example.com', $found->getEmailContact());
        $this->assertFalse($found->isConsent());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    /**
     * Test de findBy
     */
    public function testFindByConsent(): void
    {
        // Créer des contacts
        $contact1 = new Contact();
        $contact1->setEmailContact('consent_yes@example.com');
        $contact1->setConsent(true);
        
        $contact2 = new Contact();
        $contact2->setEmailContact('consent_no@example.com');
        $contact2->setConsent(false);
        
        $this->entityManager->persist($contact1);
        $this->entityManager->persist($contact2);
        $this->entityManager->flush();
        
        // Récupérer par consentement
        $results = $this->contactRepository->findBy(['consent' => true]);
        
        $this->assertNotEmpty($results);
        foreach ($results as $contact) {
            $this->assertTrue($contact->isConsent());
        }
        
        // Nettoyer
        foreach ($results as $contact) {
            $this->entityManager->remove($contact);
        }
        $contact2 = $this->entityManager->getRepository(Contact::class)->findOneBy(['emailContact' => 'consent_no@example.com']);
        if ($contact2) {
            $this->entityManager->remove($contact2);
        }
        $this->entityManager->flush();
    }

    /**
     * Test de findAll
     */
    public function testFindAll(): void
    {
        $results = $this->contactRepository->findAll();
        
        $this->assertIsArray($results);
        // Peut être vide si la base est vide
    }

    // ========================================================================
    // TESTS DE VALIDATION DES DONNÉES
    // ========================================================================

    /**
     * Test de la création d'un contact avec email vide
     */
    public function testContactWithEmptyEmail(): void
    {
        $contact = new Contact();
        $contact->setEmailContact('');
        $contact->setConsent(true);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        $id = $contact->getId();
        
        $found = $this->contactRepository->find($id);
        $this->assertNotNull($found);
        $this->assertEquals('', $found->getEmailContact());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    /**
     * Test de la création d'un contact avec consentement null
     */
    public function testContactWithNullConsent(): void
    {
        $contact = new Contact();
        $contact->setEmailContact('null_consent@example.com');
        $contact->setConsent(null);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        $id = $contact->getId();
        
        $found = $this->contactRepository->find($id);
        $this->assertNotNull($found);
        $this->assertNull($found->isConsent());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    // ========================================================================
    // TESTS DE MISE À JOUR
    // ========================================================================

    /**
     * Test de la mise à jour d'un contact
     */
    public function testUpdateContact(): void
    {
        // Créer un contact
        $contact = new Contact();
        $contact->setEmailContact('original@example.com');
        $contact->setConsent(true);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        $id = $contact->getId();
        
        // Mettre à jour
        $contact->setEmailContact('updated@example.com');
        $contact->setConsent(false);
        $this->entityManager->flush();
        
        // Vérifier la mise à jour
        $found = $this->contactRepository->find($id);
        $this->assertNotNull($found);
        $this->assertEquals('updated@example.com', $found->getEmailContact());
        $this->assertFalse($found->isConsent());
        
        // Nettoyer
        $this->entityManager->remove($found);
        $this->entityManager->flush();
    }

    // ========================================================================
    // TESTS DE SUPPRESSION
    // ========================================================================

    /**
     * Test de la suppression d'un contact
     */
    public function testDeleteContact(): void
    {
        // Créer un contact
        $contact = new Contact();
        $contact->setEmailContact('to_delete@example.com');
        $contact->setConsent(true);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        $id = $contact->getId();
        
        // Supprimer
        $this->entityManager->remove($contact);
        $this->entityManager->flush();
        
        // Vérifier la suppression
        $found = $this->contactRepository->find($id);
        $this->assertNull($found);
    }

    // ========================================================================
    // TESTS DE RECHERCHE AVEC CRITÈRES COMPLEXES
    // ========================================================================

    /**
     * Test de la recherche avec plusieurs critères
     */
    public function testFindByMultipleCriteria(): void
    {
        // Créer un contact
        $contact = new Contact();
        $contact->setEmailContact('multi_criteria@example.com');
        $contact->setConsent(true);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        // Rechercher
        $results = $this->contactRepository->findBy([
            'emailContact' => 'multi_criteria@example.com',
            'consent' => true,
        ]);
        
        $this->assertNotEmpty($results);
        $this->assertCount(1, $results);
        
        // Nettoyer
        foreach ($results as $c) {
            $this->entityManager->remove($c);
        }
        $this->entityManager->flush();
    }
}
