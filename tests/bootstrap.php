<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__).'/vendor/autoload.php';

// Charger explicitement WebTestCase pour éviter les problèmes de chargement avec PHPUnit 9.6
if (class_exists('Symfony\Bundle\FrameworkBundle\Kernel')) {
    require dirname(__DIR__).'/vendor/symfony/framework-bundle/Test/WebTestCase.php';
    require dirname(__DIR__).'/vendor/symfony/framework-bundle/Test/KernelTestCase.php';
}

if (method_exists(Dotenv::class, 'bootEnv')) {
    (new Dotenv())->bootEnv(dirname(__DIR__).'/.env');
}
