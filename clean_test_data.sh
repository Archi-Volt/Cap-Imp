#!/bin/bash

# Script pour nettoyer les données de test créées par les tests PHPUnit
# Usage: ./clean_test_data.sh [env]
#   env: dev (par défaut) ou test

cd "$(dirname "$0")"

ENV="${1:-dev}"

echo "=========================================="
echo "Nettoyage des données de test (env: $ENV)"
echo "=========================================="
echo ""

# Supprimer les utilisateurs de test
echo "Nettoyage des utilisateurs de test..."
php bin/console doctrine:query:sql "
    DELETE FROM \"user\" 
    WHERE username LIKE 'test_%';
" --env=$ENV 2>&1 | grep -v "^$"

echo ""

# Supprimer les produits de test
echo "Nettoyage des produits de test..."
php bin/console doctrine:query:sql "
    DELETE FROM product 
    WHERE product_name LIKE 'Test %' 
       OR product_name LIKE 'Minimal %' 
       OR product_name LIKE 'Partial %' 
       OR product_name LIKE 'Multi Screen %' 
       OR product_name LIKE 'Default %' 
       OR product_name LIKE 'Redirect %' 
       OR product_name = 'Test Product';
" --env=$ENV 2>&1 | grep -v "^$"

echo ""

# Supprimer les contacts de test
echo "Nettoyage des contacts de test..."
php bin/console doctrine:query:sql "
    DELETE FROM contact 
    WHERE email_contact LIKE 'test_%' 
       OR email_contact LIKE '%null_consent%';
" --env=$ENV 2>&1 | grep -v "^$"

echo ""
echo "=========================================="
echo "✅ Nettoyage terminé"
echo "=========================================="
