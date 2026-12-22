<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Service\Config;

use App\Dto\Config\RegistreConfigDto;
use App\Dto\Config\RegistreDto;

/**
 * Service pour la configuration des registres de conformité
 * Encapsule l'accès à config/registre/config.json
 */
readonly class RegistreConfigService
{
    private RegistreConfigDto $config;

    public function __construct(
        private ConfigLoaderInterface $configLoader,
        string $configPath = 'config/registre/config.json',
        ?string $schemaPath = 'config/schemas/registre-config-schema.json',
    ) {
        $data = $this->configLoader->load($configPath, $schemaPath);
        $this->config = RegistreConfigDto::fromArray($data);
    }

    /**
     * Récupère le DTO de configuration complet
     */
    public function getConfig(): RegistreConfigDto
    {
        return $this->config;
    }

    /**
     * Récupère un registre par sa clé
     */
    public function getRegistre(?string $key): ?RegistreDto
    {
        return $this->config->getRegistre($key);
    }

    /**
     * Vérifie si un registre existe
     */
    public function hasRegistre(?string $key): bool
    {
        return $this->config->hasRegistre($key);
    }

    /**
     * Récupère toutes les clés des registres disponibles
     *
     * @return string[]
     */
    public function getRegistreKeys(): array
    {
        return $this->config->getRegistreKeys();
    }

    /**
     * Récupère tous les registres
     *
     * @return RegistreDto[]
     */
    public function getAllRegistres(): array
    {
        return $this->config->getAllRegistres();
    }

    /**
     * Récupère les filtres pour un registre
     *
     * @return array{concepts?: string[], nature?: string}
     */
    public function getFiltres(?string $registreKey): array
    {
        $registre = $this->getRegistre($registreKey);
        if (!$registre) {
            return [];
        }
        return $registre->filtres;
    }

    /**
     * Récupère les concepts pour un registre
     *
     * @return string[]
     */
    public function getConcepts(?string $registreKey): array
    {
        $registre = $this->getRegistre($registreKey);
        return $registre?->getConcepts() ?? [];
    }

    /**
     * Récupère la nature pour un registre
     */
    public function getNature(?string $registreKey): ?string
    {
        $registre = $this->getRegistre($registreKey);
        return $registre?->getNature();
    }

    /**
     * Récupère les colonnes pour un registre
     *
     * @return array<int, array{label: string, champ?: string, style?: string}>
     */
    public function getColonnes(?string $registreKey): array
    {
        $registre = $this->getRegistre($registreKey);
        if (!$registre) {
            return [];
        }

        $colonnes = [];
        foreach ($registre->colonnes as $index => $colonne) {
            $colonnes[$index] = [
                'label' => $colonne->label,
                'champ' => $colonne->champ,
                'style' => $colonne->style,
            ];
        }

        return $colonnes;
    }

    /**
     * Récupère le libellé d'un registre
     */
    public function getLabel(?string $registreKey): ?string
    {
        $registre = $this->getRegistre($registreKey);
        return $registre?->label;
    }
}
