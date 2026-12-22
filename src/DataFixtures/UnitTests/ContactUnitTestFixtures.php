<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\DataFixtures\UnitTests;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Contact;

class ContactUnitTestFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Créer un contact valide
        $contact1 = new Contact();
        $contact1->setEmailContact('test@example.com');
        $contact1->setConsent(true);
        $manager->persist($contact1);
        $this->addReference('contact-valid', $contact1);

        // Créer un contact sans consentement
        $contact2 = new Contact();
        $contact2->setEmailContact('no-consent@example.com');
        $contact2->setConsent(false);
        $manager->persist($contact2);
        $this->addReference('contact-no-consent', $contact2);

        // Créer un contact avec email vide
        $contact3 = new Contact();
        $contact3->setEmailContact('');
        $contact3->setConsent(true);
        $manager->persist($contact3);
        $this->addReference('contact-empty-email', $contact3);

        $manager->flush();
    }
}
