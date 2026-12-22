<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Service\Config;

use App\Dto\Config\UserConfigListDto;

/**
 * Service pour la configuration des utilisateurs
 * Encapsule l'accès à config/user/config.json
 */
readonly class UserConfigService
{
    private UserConfigListDto $config;

    public function __construct(
        private ConfigLoaderInterface $configLoader,
        string $configPath = 'config/user/config.json',
        ?string $schemaPath = null,
    ) {
        $data = $this->configLoader->load($configPath, $schemaPath);
        $this->config = UserConfigListDto::fromArray($data);
    }

    /**
     * Récupère le DTO de configuration
     */
    public function getConfig(): UserConfigListDto
    {
        return $this->config;
    }

    /**
     * Récupère la liste des noms de profils
     *
     * @return string[]
     */
    public function getProfileNames(): array
    {
        return $this->config->getProfileNames();
    }
}
