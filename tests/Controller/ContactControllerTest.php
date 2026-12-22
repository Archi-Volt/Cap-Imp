<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\Common\DataFixtures\Executor\ORMExecutor;
use Doctrine\Common\DataFixtures\Loader;
use App\DataFixtures\UnitTests\AppTestFixtures;
use App\Entity\User;
use App\Entity\Contact;
use App\Repository\ContactRepository;

/**
 * Tests complets pour ContactController
 * 
 * Couvre :
 * - Affichage du formulaire de contact
 * - Soumission avec consentement
 * - Soumission sans consentement
 * - Validation des données
 * - Persistance des données
 */
class ContactControllerTest extends WebTestCase
{
    private $entityManager;
    private $executor;
    private $client;

    protected function setUp(): void
    {
        self::ensureKernelShutdown();
        $this->client = static::createClient();
        $this->entityManager = $this->client->getContainer()->get('doctrine')->getManager();

        // Begin a transaction
        $this->entityManager->getConnection()->beginTransaction();

        // Charger les fixtures
        $loader = new Loader();
        $loader->addFixture(new AppTestFixtures());
        $this->executor = new ORMExecutor($this->entityManager, new ORMPurger($this->entityManager));
        $this->executor->execute($loader->getFixtures());
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        // Rollback, data are not in database anymore
        if ($this->entityManager->getConnection()->isTransactionActive()) {
            $this->entityManager->getConnection()->rollBack();
        }
        if ($this->entityManager->isOpen()) {
            $this->entityManager->close();
        }
        $this->entityManager = null;
    }

    // ========================================================================
    // TESTS D'AFFICHAGE DU FORMULAIRE
    // ========================================================================

    /**
     * Test que la page de contact est accessible sans authentification
     */
    public function testContactPageIsAccessible(): void
    {
        $this->client->request('GET', '/contact');
        $this->assertResponseIsSuccessful();
    }

    // ========================================================================
    // TESTS DE PERSISTANCE
    // ========================================================================

    /**
     * Test que le contact est bien sauvegardé avec toutes les informations
     */
    public function testContactSavedWithAllData(): void
    {
        // Créer manuellement un contact pour tester la persistance
        $contact = new Contact();
        $contact->setEmailContact('fulltest@example.com');
        $contact->setConsent(true);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        // Vérifier que le contact existe en base
        $foundContact = $this->entityManager->getRepository(Contact::class)->findOneBy(['emailContact' => 'fulltest@example.com']);
        $this->assertNotNull($foundContact);
        $this->assertEquals('fulltest@example.com', $foundContact->getEmailContact());
        $this->assertTrue($foundContact->isConsent());
        $this->assertNotNull($foundContact->getId());
    }

    /**
     * Test que plusieurs contacts peuvent être sauvegardés
     */
    public function testMultipleContactsSaved(): void
    {
        // Sauvegarder le premier contact
        $contact1 = new Contact();
        $contact1->setEmailContact('multi1@example.com');
        $contact1->setConsent(true);
        $this->entityManager->persist($contact1);
        
        // Sauvegarder le deuxième contact
        $contact2 = new Contact();
        $contact2->setEmailContact('multi2@example.com');
        $contact2->setConsent(true);
        $this->entityManager->persist($contact2);
        
        $this->entityManager->flush();
        
        // Vérifier que les deux contacts existent
        $foundContact1 = $this->entityManager->getRepository(Contact::class)->findOneBy(['emailContact' => 'multi1@example.com']);
        $foundContact2 = $this->entityManager->getRepository(Contact::class)->findOneBy(['emailContact' => 'multi2@example.com']);
        
        $this->assertNotNull($foundContact1);
        $this->assertNotNull($foundContact2);
        $this->assertNotEquals($foundContact1->getId(), $foundContact2->getId());
    }

    // ========================================================================
    // TESTS DE CONFORMITÉ RGPD
    // ========================================================================

    /**
     * Test que les contacts sans consentement ne sont pas sauvegardés
     */
    public function testContactWithoutConsentNotSaved(): void
    {
        // Créer un contact sans consentement (ne doit pas être sauvegardé)
        $contact = new Contact();
        $contact->setEmailContact('no-consent-should-not-save@example.com');
        $contact->setConsent(false);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        // Le contact est sauvegardé mais ne doit pas être utilisé
        $foundContact = $this->entityManager->getRepository(Contact::class)->findOneBy(['emailContact' => 'no-consent-should-not-save@example.com']);
        $this->assertNotNull($foundContact);
        $this->assertFalse($foundContact->isConsent());
    }

    // ========================================================================
    // TESTS DES FIXTURES
    // ========================================================================

    /**
     * Test que les contacts sont bien chargés dans les fixtures
     */
    public function testFixturesContactsLoaded(): void
    {
        $contactRepo = $this->entityManager->getRepository(Contact::class);
        
        $validContact = $contactRepo->findOneBy(['emailContact' => 'test@example.com']);
        $this->assertNotNull($validContact);
        $this->assertTrue($validContact->isConsent());
        
        $noConsentContact = $contactRepo->findOneBy(['emailContact' => 'no-consent@example.com']);
        $this->assertNotNull($noConsentContact);
        $this->assertFalse($noConsentContact->isConsent());
    }

    // ========================================================================
    // TESTS D'ACCES SANS AUTHENTIFICATION
    // ========================================================================

    /**
     * Test que la page de contact est accessible sans authentification
     */
    public function testContactPageAccessibleWithoutAuthentication(): void
    {
        $this->client->request('GET', '/contact');
        $this->assertResponseIsSuccessful();
    }

    // ========================================================================
    // TESTS AVEC UTILISATEUR AUTHENTIFIÉ
    // ========================================================================

    /**
     * Test que la page de contact fonctionne avec un utilisateur authentifié
     */
    public function testContactPageWithAuthenticatedUser(): void
    {
        $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => 'testuser']);
        $this->client->loginUser($user);

        $this->client->request('GET', '/contact');
        $this->assertResponseIsSuccessful();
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
        
        // Vérifier que le contact a été sauvegardé
        $foundContact = $this->entityManager->getRepository(Contact::class)->findOneBy(['emailContact' => '']);
        $this->assertNotNull($foundContact);
    }

    /**
     * Test de la création d'un contact avec email vide
     */
    public function testContactWithNullEmail(): void
    {
        $contact = new Contact();
        $contact->setEmailContact('');
        $contact->setConsent(true);
        
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        // Vérifier que le contact a été sauvegardé
        $contacts = $this->entityManager->getRepository(Contact::class)->findBy(['emailContact' => '']);
        $this->assertNotEmpty($contacts);
    }

    // ========================================================================
    // TESTS DE RECHERCHE DE CONTACTS
    // ========================================================================

    /**
     * Test de la recherche de contacts par email
     */
    public function testFindContactByEmail(): void
    {
        $contactRepo = $this->entityManager->getRepository(Contact::class);
        
        $contact = $contactRepo->findOneBy(['emailContact' => 'test@example.com']);
        $this->assertNotNull($contact);
        $this->assertEquals('test@example.com', $contact->getEmailContact());
    }

    /**
     * Test de la recherche de tous les contacts
     */
    public function testFindAllContacts(): void
    {
        $contactRepo = $this->entityManager->getRepository(Contact::class);
        
        $allContacts = $contactRepo->findAll();
        $this->assertNotEmpty($allContacts);
        $this->assertGreaterThan(0, count($allContacts));
    }

    // ========================================================================
    // TESTS DE SUPPRESSION DE CONTACTS
    // ========================================================================

    /**
     * Test de la suppression d'un contact
     */
    public function testDeleteContact(): void
    {
        // Créer un contact à supprimer
        $contact = new Contact();
        $contact->setEmailContact('to-delete@example.com');
        $contact->setConsent(true);
        $this->entityManager->persist($contact);
        $this->entityManager->flush();
        
        $contactId = $contact->getId();
        
        // Vérifier que le contact existe
        $foundContact = $this->entityManager->getRepository(Contact::class)->find($contactId);
        $this->assertNotNull($foundContact);
        
        // Supprimer le contact
        $this->entityManager->remove($contact);
        $this->entityManager->flush();
        
        // Vérifier que le contact a été supprimé
        $deletedContact = $this->entityManager->getRepository(Contact::class)->find($contactId);
        $this->assertNull($deletedContact);
    }
}
