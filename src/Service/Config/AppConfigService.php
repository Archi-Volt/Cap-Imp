<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Service\Config;

use App\Dto\Config\AppConfigDto;

/**
 * Service pour la configuration globale de l'application
 * Encapsule l'accès à data/config.json
 */
readonly class AppConfigService
{
    private AppConfigDto $config;

    public function __construct(
        private ConfigLoaderInterface $configLoader,
        string $configPath = 'data/config.json',
        ?string $schemaPath = 'config/schemas/app-config-schema.json',
    ) {
        $data = $this->configLoader->load($configPath, $schemaPath);
        $this->config = AppConfigDto::fromArray($data);
    }

    /**
     * Récupère le DTO de configuration
     */
    public function getConfig(): AppConfigDto
    {
        return $this->config;
    }

    /**
     * Récupère le nombre de produits par page
     */
    public function getProductPerPage(): int
    {
        return $this->config->productPerPage;
    }

    /**
     * Récupère la version de création du produit
     */
    public function getCreateProductVersion(): float
    {
        return $this->config->createProduct;
    }

    /**
     * Récupère la configuration pour le tracking 'seek'
     */
    public function getSeekConfig(): array
    {
        return $this->config->seek;
    }

    /**
     * Récupère la configuration pour le tracking 'time'
     */
    public function getTimeConfig(): array
    {
        return $this->config->time;
    }

    /**
     * Récupère la configuration pour le tracking 'click'
     */
    public function getClickConfig(): array
    {
        return $this->config->click;
    }

    /**
     * Récupère la configuration pour le tracking 'open'
     */
    public function getOpenConfig(): array
    {
        return $this->config->open;
    }

    /**
     * Récupère le poids d'une action de tracking
     */
    public function getTrackingWeight(string $action): ?float
    {
        return match ($action) {
            'seek' => $this->config->seek['weight'] ?? null,
            'time' => $this->config->time['weight'] ?? null,
            'click' => $this->config->click['weight'] ?? null,
            'open' => $this->config->open['weight'] ?? null,
            default => null,
        };
    }
}
