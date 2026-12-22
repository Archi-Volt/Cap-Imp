<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Dto\Config;

/**
 * DTO pour la liste complète de configuration des utilisateurs
 */
readonly class UserConfigListDto
{
    /**
     * @var UserConfigDto[]
     */
    public array $configs;

    public function __construct(UserConfigDto ...$configs)
    {
        $this->configs = $configs;
    }

    /**
     * Crée une instance à partir d'un tableau de données
     */
    public static function fromArray(array $data): self
    {
        $configs = [];
        foreach ($data as $configData) {
            $configs[] = UserConfigDto::fromArray($configData);
        }
        return new self(...$configs);
    }

    /**
     * Convertit en tableau
     */
    public function toArray(): array
    {
        $result = [];
        foreach ($this->configs as $config) {
            $result[] = $config->toArray();
        }
        return $result;
    }

    /**
     * Récupère la configuration par attribut
     */
    public function getConfigByAttribute(string $attribute): ?UserConfigDto
    {
        foreach ($this->configs as $config) {
            if ($config->attribute === $attribute) {
                return $config;
            }
        }
        return null;
    }

    /**
     * Récupère les noms de profils
     *
     * @return string[]
     */
    public function getProfileNames(): array
    {
        $profileConfig = $this->getConfigByAttribute('profile');
        return $profileConfig?->getProfileNames() ?? [];
    }
}
