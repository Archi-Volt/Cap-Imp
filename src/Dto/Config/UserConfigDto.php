<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Dto\Config;

/**
 * DTO pour la configuration des utilisateurs (config/user/config.json)
 */
readonly class UserConfigDto
{
    public function __construct(
        public string $attribute,
        public array $profiles,
    ) {
    }

    /**
     * Crée une instance à partir d'un tableau associatif
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['attribute'] ?? '',
            $data['profiles'] ?? [],
        );
    }

    /**
     * Convertit en tableau
     */
    public function toArray(): array
    {
        return [
            'attribute' => $this->attribute,
            'profiles' => $this->profiles,
        ];
    }

    /**
     * Récupère la liste des noms de profils
     *
     * @return string[]
     */
    public function getProfileNames(): array
    {
        $names = [];
        if (isset($this->profiles[0]) && is_array($this->profiles[0])) {
            foreach ($this->profiles[0] as $role) {
                if (is_array($role) && isset($role['name'])) {
                    $names[] = $role['name'];
                }
            }
        }
        return $names;
    }
}
