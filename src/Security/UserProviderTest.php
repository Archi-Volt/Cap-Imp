<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

// src/Security/UserProviderTest.php
namespace App\Security;

use App\Entity\User;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class UserProviderTest implements UserProviderInterface
{
    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        // Pour les tests, retourner null si l'utilisateur n'existe pas
        // Cela permettra au controller de gérer l'erreur 401
        return null;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        return $user; // NE PAS rafraîchir depuis la base
    }

    public function supportsClass(string $class): bool
    {
        return $class === User::class;
    }
}