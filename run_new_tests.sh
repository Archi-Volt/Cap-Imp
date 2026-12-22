#!/bin/bash

# Script pour lancer tous les nouveaux tests PHPUnit développés

cd "$(dirname "$0")"

echo "=========================================="
echo "Lancement des nouveaux tests PHPUnit"
echo "=========================================="
echo ""

# Vérifier que PHPUnit existe
if [ ! -f "vendor/bin/phpunit" ]; then
    echo "Erreur : PHPUnit non trouvé"
    echo "Exécutez : composer install"
    exit 1
fi

# Exécuter tous les tests nouveaux ensemble
php vendor/bin/phpunit \
    tests/Entity/ContactTest.php \
    tests/Entity/TrackerTest.php \
    tests/Entity/UserTest.php \
    tests/Repository/ContactRepositoryTest.php \
    tests/Repository/ProductRepositoryTest.php \
    tests/Repository/TrackerRepositoryTest.php \
    tests/Repository/UserRepositoryTest.php \
    tests/Form/ContactTypeTest.php \
    tests/Form/ProductTypeTest.php \
    tests/Service/Config/UserConfigServiceTest.php \
    tests/Service/TrackerFacadeTest.php \
    tests/Controller/AccueilControllerTest.php \
    tests/Controller/AuthControllerTest.php \
    tests/Controller/CreateProductControllerTest.php \
    tests/Controller/DocControllerTest.php \
    tests/Controller/IaControllerTest.php \
    tests/Controller/ProductSearchControllerTest.php \
    tests/Controller/RankingControllerTest.php \
    tests/Controller/RGPDControllerTest.php \
    tests/Controller/SecurityControllerTest.php \
    tests/Controller/TrackerControllerTest.php

EXIT_CODE=$?

echo ""
echo "=========================================="
if [ $EXIT_CODE -eq 0 ]; then
    echo "✅ Tous les tests ont passé"
else
    echo "❌ Certains tests ont échoué (code: $EXIT_CODE)"
fi
echo "=========================================="

exit $EXIT_CODE
