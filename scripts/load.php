<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

$flagFile = __DIR__ . '/../var/fixtures_loaded.flag';

if (file_exists($flagFile)) {
    echo "Fixtures already loaded, skipping.\n";
    exit(0);
}

echo "Loading fixtures...\n";
passthru('php bin/console doctrine:fixtures:load --no-interaction', $exitCode);

if ($exitCode === 0) {
    touch($flagFile);
    echo "Fixtures loaded and flag created.\n";
} else {
    echo "Error loading fixtures.\n";
}