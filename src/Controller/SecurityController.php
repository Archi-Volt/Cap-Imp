<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login/index.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/forgot-password', name: 'app_forgot_password_mailto', methods: ['POST'])]
    public function mailto(
        Request $request,
        TranslatorInterface $translator,
        #[Autowire('%contact_mail%')] string $contactMail
    ): RedirectResponse {
        $username = $request->request->get('username', 'A REMPLIR');
        $subject = $translator->trans('login-forgot-subject');
        $body = $translator->trans('login-forgot-body', ['%user%' => $username]);

        $mailto = sprintf(
            'mailto:%s?subject=%s&body=%s',
            $contactMail,
            rawurlencode($subject),
            rawurlencode($body)
        );

        return new RedirectResponse($mailto);
    }
}
