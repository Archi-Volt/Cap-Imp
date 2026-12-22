#!/usr/bin/env php
<?php
// Script personnalisé pour exécuter les tests fonctionnels Symfony
// Résout le problème de chargement de WebTestCase avec PHPUnit 9.x

// 1. Charger l'autoloader de Composer
require __DIR__ . '/../vendor/autoload.php';

// 2. Définir les variables d'environnement Symfony
putenv('APP_ENV=test');
putenv('KERNEL_CLASS=App\Kernel');
putenv('SHELL_VERBOSITY=-1');

// 3. Charger le .env
if (class_exists('Symfony\Component\Dotenv\Dotenv')) {
    (new Symfony\Component\Dotenv\Dotenv())->bootEnv(__DIR__ . '/../.env');
}

// 4. Vérifier que les classes Symfony sont chargées
// (L'autoloader devrait déjà les avoir chargées, mais on vérifie)
if (!class_exists('Symfony\Bundle\FrameworkBundle\Test\WebTestCase')) {
    require __DIR__ . '/../vendor/symfony/framework-bundle/Test/WebTestCase.php';
}
if (!class_exists('Symfony\Bundle\FrameworkBundle\Test\KernelTestCase')) {
    require __DIR__ . '/../vendor/symfony/framework-bundle/Test/KernelTestCase.php';
}

// 5. Maintenant exécuter PHPUnit avec le bon bootstrap
echo "\n=== Lancement des tests fonctionnels ===\n\n";

// Chemin vers PHPUnit dans l'environnement isolé du bridge
$phpunitPaths = [
    __DIR__ . '/../vendor/bin/.phpunit/phpunit-9.5-0/phpunit',
    __DIR__ . '/../vendor/bin/phpunit',
];

foreach ($phpunitPaths as $phpunit) {
    if (file_exists($phpunit)) {
        $command = 'php ' . escapeshellarg($phpunit) . ' --bootstrap ' . escapeshellarg(__DIR__ . '/../vendor/autoload.php') . ' -c ' . escapeshellarg(__DIR__ . '/../phpunit.functional.xml');
        echo "Exécution: $command\n\n";
        passthru($command, $exitCode);
        exit($exitCode);
    }
}

echo "ERREUR: PHPUnit non trouvé!\n";
echo "Essayez d'abord: ./composer.phar install\n";
exit(1);
