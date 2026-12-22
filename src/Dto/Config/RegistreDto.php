<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Dto\Config;

/**
 * DTO pour un registre de conformité (RGPD, IA Act, etc.)
 */
readonly class RegistreDto
{
    public function __construct(
        public string $label,
        public array $filtres,
        /** @var RegistreColumnDto[] */
        public array $colonnes,
    ) {
    }

    /**
     * Crée une instance à partir d'un tableau associatif
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        $colonnes = [];
        if (isset($data['colonnes'])) {
            foreach ($data['colonnes'] as $colonneData) {
                $colonnes[] = RegistreColumnDto::fromArray($colonneData);
            }
        }

        return new self(
            $data['label'],
            $data['filtres'] ?? [],
            $colonnes,
        );
    }

    /**
     * Convertit en tableau associatif
     */
    public function toArray(): array
    {
        $colonnes = [];
        foreach ($this->colonnes as $colonne) {
            $colonnes[] = $colonne->toArray();
        }

        return [
            'label' => $this->label,
            'filtres' => $this->filtres,
            'colonnes' => $colonnes,
        ];
    }

    /**
     * Récupère les concepts du filtre si présent
     *
     * @return string[]|null
     */
    public function getConcepts(): ?array
    {
        return $this->filtres['concepts'] ?? null;
    }

    /**
     * Récupère la nature du filtre si présente
     */
    public function getNature(): ?string
    {
        return $this->filtres['nature'] ?? null;
    }
}
