<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Dto\Config;

/**
 * DTO pour la configuration des registres (config/registre/config.json)
 */
readonly class RegistreConfigDto
{
    /**
     * @var RegistreDto[]
     */
    public array $registres;

    public function __construct(RegistreDto ...$registres)
    {
        $this->registres = $registres;
    }

    /**
     * Crée une instance à partir d'un tableau associatif
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $registres = [];
        if (isset($data['registres'])) {
            foreach ($data['registres'] as $key => $registreData) {
                $registres[$key] = RegistreDto::fromArray($registreData);
            }
        }
        return new self(...$registres);
    }

    /**
     * Convertit en tableau
     */
    public function toArray(): array
    {
        $result = [];
        foreach ($this->registres as $key => $registre) {
            $result[$key] = $registre->toArray();
        }
        return [
            'registres' => $result,
        ];
    }

    /**
     * Récupère un registre par sa clé
     */
    public function getRegistre(?string $key): ?RegistreDto
    {
        if ($key === null) {
            return null;
        }
        return $this->registres[$key] ?? null;
    }

    /**
     * Vérifie si un registre existe
     */
    public function hasRegistre(?string $key): bool
    {
        if ($key === null) {
            return false;
        }
        return isset($this->registres[$key]);
    }

    /**
     * Récupère toutes les clés des registres
     *
     * @return string[]
     */
    public function getRegistreKeys(): array
    {
        return array_keys($this->registres);
    }

    /**
     * Récupère tous les registres
     *
     * @return RegistreDto[]
     */
    public function getAllRegistres(): array
    {
        return $this->registres;
    }
}
