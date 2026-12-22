<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $contact = new Contact();
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($form->getClickedButton()->getName() == 'save' && $contact->isConsent() === true) {
                $entityManager->persist($contact);
                $entityManager->flush();

                // Ne jamais envoyer l'entité Contact au template pour la conformité RGPD
                return $this->render('recontact/inscription/index.html.twig', [
                    'success' => true,
                    'message' => 'Votre demande a été enregistrée avec succès.'
                ]);
            }
            // Consentement non donné : ne pas persister les données (conformité RGPD)
            if ($form->getClickedButton()->getName() == 'save' && $contact->isConsent() === false) {
                return $this->render('contact/index.html.twig', [
                    'form' => $form->createView(),
                    'error' => 'Vous devez accepter les conditions pour vous inscrire.'
                ]);
            }
        }

        return $this->render('contact/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
