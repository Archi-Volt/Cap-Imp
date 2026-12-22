<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Service\Config;

use App\Dto\Config\TunnelConfigDto;
use App\Dto\Config\TunnelStepDto;

/**
 * Service pour la configuration du tunnel de création de produit
 * Encapsule l'accès à config/tunnel/config.json
 */
readonly class TunnelConfigService
{
    private TunnelConfigDto $config;

    public function __construct(
        private ConfigLoaderInterface $configLoader,
        string $configPath = 'config/tunnel/config.json',
        ?string $schemaPath = 'config/schemas/tunnel-config-schema.json',
    ) {
        $data = $this->configLoader->load($configPath, $schemaPath);
        $this->config = TunnelConfigDto::fromArray($data);
    }

    /**
     * Récupère le DTO de configuration complet
     */
    public function getConfig(): TunnelConfigDto
    {
        return $this->config;
    }

    /**
     * Récupère une étape par son numéro
     */
    public function getStep(int $stepNumber): ?TunnelStepDto
    {
        return $this->config->getStep($stepNumber);
    }

    /**
     * Vérifie si une étape existe
     */
    public function hasStep(int $stepNumber): bool
    {
        return $this->config->hasStep($stepNumber);
    }

    /**
     * Récupère toutes les étapes
     *
     * @return TunnelStepDto[]
     */
    public function getAllSteps(): array
    {
        return $this->config->getAllSteps();
    }

    /**
     * Récupère le nombre total d'étapes
     */
    public function getStepCount(): int
    {
        return $this->config->count();
    }

    /**
     * Récupère une étape par son numéro (alias de getStep)
     *
     * @deprecated Utilisez getStep() à la place
     */
    public function getStepByNumber(int $stepNumber): ?TunnelStepDto
    {
        return $this->getStep($stepNumber);
    }

    /**
     * Récupère le titre de l'onglet pour une étape
     */
    public function getTabTitle(int $stepNumber): ?string
    {
        $step = $this->getStep($stepNumber);
        return $step?->tab_title;
    }

    /**
     * Récupère le titre pour une étape
     */
    public function getTitle(int $stepNumber): ?string
    {
        $step = $this->getStep($stepNumber);
        return $step?->title;
    }

    /**
     * Récupère les boutons pour une étape
     *
     * @return array{button1?: array, button2?: array, button3?: array}
     */
    public function getButtons(int $stepNumber): array
    {
        $step = $this->getStep($stepNumber);
        if (!$step) {
            return [];
        }

        $buttons = [];
        if ($step->button_1_title !== null) {
            $buttons['button1'] = [
                'image' => $step->button_1_image,
                'title' => $step->button_1_title,
                'value' => $step->button_1_value,
            ];
        }
        if ($step->button_2_title !== null) {
            $buttons['button2'] = [
                'image' => $step->button_2_image,
                'title' => $step->button_2_title,
                'value' => $step->button_2_value,
            ];
        }
        if ($step->button_3_title !== null) {
            $buttons['button3'] = [
                'image' => $step->button_3_image,
                'title' => $step->button_3_title,
                'value' => $step->button_3_value,
            ];
        }

        return $buttons;
    }

    /**
     * Récupère les tags pour une étape
     */
    public function getTags(int $stepNumber): ?array
    {
        $step = $this->getStep($stepNumber);
        return $step?->tags;
    }
}
