<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Service\Config\TunnelConfigService;
use App\Service\Config\UserConfigService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    public function __construct(
        private UserConfigService $userConfig,
        private TunnelConfigService $tunnelConfig,
    ) {
    }

    #[Route('/admin', name: 'app_admin')]
    public function index(UserRepository $userRepository): Response
    {
        $users = $userRepository->findAll();

        usort($users, function (User $a, User $b) {
            $isAdminA = in_array('ROLE_ADMIN', $a->getRoles());
            $isAdminB = in_array('ROLE_ADMIN', $b->getRoles());

            if ($isAdminA && !$isAdminB) {
                return -1;
            } elseif (!$isAdminA && $isAdminB) {
                return 1;
            } else {
                return strcmp($a->getUsername(), $b->getUsername());
            }
        });

        // Utilisation du service UserConfig pour les profils
        $profilesList = $this->userConfig->getProfileNames();

        // Utilisation du service TunnelConfig pour les domaines
        $domainsList = [];
        $step8 = $this->tunnelConfig->getStep(8);
        if ($step8 && $step8->tags !== null && isset($step8->tags[0])) {
            $tagGroup = $step8->tags[0];
            for ($i = 1; $i <= 8; $i++) {
                $tagKey = "tag_{$i}";
                if (isset($tagGroup[$tagKey]['text'])) {
                    $domainsList[] = $tagGroup[$tagKey]['text'];
                }
            }
        }

        return $this->render('admin/index.html.twig', [
            'users' => $users,
            'profilesList' => $profilesList,
            'domainsList' => $domainsList,
        ]);
    }

    #[Route('/admin-add_user', name: 'app_admin-add_user', methods: ['POST'])]
    public function addUser(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $username = $request->request->get('username');
        $plainPassword = $request->request->get('password');
        $confirmPassword = $request->request->get('confirm_password');

        if (!$username || !$plainPassword || $plainPassword !== $confirmPassword) {
            return $this->redirectToRoute('app_admin');
        }

        $user = new User();
        $user->setUsername($username);
        $user->setRoles(['ROLE_USER']);

        $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
        $user->setPassword($hashedPassword);

        $em->persist($user);
        $em->flush();

        return $this->redirectToRoute('app_admin');
    }

    #[Route('/admin-change_password/{id}', name: 'app_admin-change_password', methods: ['POST'])]
    public function changePassword(int $id, Request $request, UserRepository $userRepository, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = $userRepository->find($id);

        if (!$user) {
            return $this->redirectToRoute('app_admin');
        }

        $newPassword = $request->request->get('new_password');
        $confirmPassword = $request->request->get('confirm_password');

        if (!$newPassword || $newPassword !== $confirmPassword) {
            return $this->redirectToRoute('app_admin');
        }

        $hashedPassword = $passwordHasher->hashPassword($user, $newPassword);
        $user->setPassword($hashedPassword);

        $em->flush();

        return $this->redirectToRoute('app_admin');
    }

    #[Route('/admin-delete_user/{id}', name: 'app_admin-delete_user', methods: ['POST'])]
    public function deleteUser(int $id, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $user = $userRepository->find($id);

        if (!$user) {
            return $this->redirectToRoute('app_admin');
        }

        if ($this->getUser() && $this->getUser()->getId() === $user->getId()) {
            return $this->redirectToRoute('app_admin');
        }

        $em->remove($user);
        $em->flush();

        return $this->redirectToRoute('app_admin');
    }

    #[Route('/admin-change_profile/{id}', name: 'app_admin-change_profile', methods: ['POST'])]
    public function changeProfile(int $id, Request $request, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $user = $userRepository->find($id);

        $selectedProfiles = $request->request->all('profiles');

        if (!$user) {
            return $this->redirectToRoute('app_admin');
        }

        $user->setProfiles($selectedProfiles);
        $em->flush();

        return $this->redirectToRoute('app_admin');
    }

    #[Route('/admin-change_domain/{id}', name: 'app_admin-change_domain', methods: ['POST'])]
    public function changeDomain(int $id, Request $request, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $user = $userRepository->find($id);

        $selectedDomains = $request->request->all('domains');

        if (!$user) {
            return $this->redirectToRoute('app_admin');
        }

        $user->setDomains($selectedDomains);
        $em->flush();

        return $this->redirectToRoute('app_admin');
    }
}
