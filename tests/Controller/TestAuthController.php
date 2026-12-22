<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class TestAuthController extends WebTestCase
{
    public function testTestAuthUnauthenticated(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/test/auth');
        $this->assertEquals(Response::HTTP_UNAUTHORIZED, $client->getResponse()->getStatusCode());
    }

    public function testTestAuthAuthenticated(): void
    {
        $client = static::createClient();
        $user = $this->createMockUserWithRole('ROLE_USER');
        
        $container = $client->getContainer();
        $em = $container->get('doctrine')->getManager();
        $em->persist($user);
        $em->flush();
        
        $client->loginUser($user);

        $client->request('GET', '/api/test/auth');
        $this->assertEquals(Response::HTTP_OK, $client->getResponse()->getStatusCode());
    }

    // ... autres tests

    private function createMockUserWithRole(string $role): \App\Entity\User
    {
        $user = new \App\Entity\User();
        $user->setRoles([$role]);
        $user->setUsername('testuser_' . uniqid());
        $user->setPassword('hashed_password');
        return $user;
    }
}