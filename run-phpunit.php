<?php

// Charger l'autoloader de Composer AVANT PHPUnit
require __DIR__ . '/vendor/autoload.php';

// Maintenant lancer PHPUnit
$phpunit = __DIR__ . '/vendor/bin/phpunit';
$args = $_SERVER['argv'] ?? [];
array_shift($args); // Retirer le nom du script

// Passer tous les arguments à PHPUnit
$phpunitCmd = 'php ' . escapeshellarg($phpunit);
if (!empty($args)) {
    $phpunitCmd .= ' ' . implode(' ', array_map('escapeshellarg', $args));
}

// Exécuter
system($phpunitCmd, $exitCode);
exit($exitCode);
