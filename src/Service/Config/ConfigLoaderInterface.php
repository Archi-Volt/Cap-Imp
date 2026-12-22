<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Service\Config;

use App\Exception\ConfigValidationException;

/**
 * Interface pour le chargement et la validation des configurations JSON
 */
interface ConfigLoaderInterface
{
    /**
     * Charge une configuration depuis un fichier JSON
     *
     * @param string $configPath Chemin vers le fichier JSON
     * @param string|null $schemaPath Chemin vers le schéma JSON (optionnel)
     * @return array Données décodées
     * @throws ConfigValidationException Si la validation échoue
     * @throws \RuntimeException Si le fichier est introuvable ou invalide
     */
    public function load(string $configPath, ?string $schemaPath = null): array;

    /**
     * Charge et valide une configuration avec un schéma
     *
     * @param string $configPath Chemin vers le fichier JSON
     * @param string $schemaPath Chemin vers le schéma JSON
     * @return array Données validées
     * @throws ConfigValidationException Si la validation échoue
     */
    public function loadWithSchema(string $configPath, string $schemaPath): array;

    /**
     * Valide des données contre un schéma
     *
     * @param array $data Données à valider
     * @param string $schemaPath Chemin vers le schéma JSON
     * @return array Données validées
     * @throws ConfigValidationException Si la validation échoue
     */
    public function validate(array $data, string $schemaPath): array;
}
