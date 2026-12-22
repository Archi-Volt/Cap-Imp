<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

// Charger l'autoloader de Composer
require __DIR__ . '/../vendor/autoload.php';

// Définir les variables d'environnement Symfony
putenv('APP_ENV=test');
putenv('KERNEL_CLASS=App\Kernel');
putenv('SHELL_VERBOSITY=-1');

// Charger le .env
if (class_exists('Symfony\Component\Dotenv\Dotenv')) {
    (new Symfony\Component\Dotenv\Dotenv())->bootEnv(__DIR__ . '/../.env');
}

// Charger explicitement les classes WebTestCase pour PHPUnit 9.6
if (class_exists('Symfony\Bundle\FrameworkBundle\Kernel')) {
    require __DIR__ . '/../vendor/symfony/framework-bundle/Test/WebTestCase.php';
    require __DIR__ . '/../vendor/symfony/framework-bundle/Test/KernelTestCase.php';
}
