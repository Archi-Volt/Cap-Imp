<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Dto\Config;

/**
 * DTO pour la configuration du tunnel de création de produit (config/tunnel/config.json)
 */
readonly class TunnelConfigDto
{
    /**
     * @var TunnelStepDto[]
     */
    public array $steps;

    public function __construct(TunnelStepDto ...$steps)
    {
        $this->steps = $steps;
    }

    /**
     * Crée une instance à partir d'un tableau de données
     *
     * @param array $data Tableau de données JSON
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $steps = [];
        foreach ($data as $stepData) {
            $steps[] = TunnelStepDto::fromArray($stepData);
        }
        return new self(...$steps);
    }

    /**
     * Convertit en tableau
     */
    public function toArray(): array
    {
        $result = [];
        foreach ($this->steps as $step) {
            $result[] = $step->toArray();
        }
        return $result;
    }

    /**
     * Récupère une étape par son numéro
     */
    public function getStep(int $stepNumber): ?TunnelStepDto
    {
        foreach ($this->steps as $step) {
            if ($step->step === $stepNumber) {
                return $step;
            }
        }
        return null;
    }

    /**
     * Vérifie si une étape existe
     */
    public function hasStep(int $stepNumber): bool
    {
        return $this->getStep($stepNumber) !== null;
    }

    /**
     * Récupère toutes les étapes
     *
     * @return TunnelStepDto[]
     */
    public function getAllSteps(): array
    {
        return $this->steps;
    }

    /**
     * Compte le nombre d'étapes
     */
    public function count(): int
    {
        return count($this->steps);
    }
}
